<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use RuntimeException;
use Throwable;

class ImageUpload
{
    public static function disk(): string
    {
        $disk = (string) config('filesystems.uploads', 's3');

        if ($disk === 's3' && ! self::s3IsConfigured()) {
            return 'public';
        }

        return $disk;
    }

    public static function s3IsConfigured(): bool
    {
        $bucket = config('filesystems.disks.s3.bucket');
        $key = config('filesystems.disks.s3.key');
        $secret = config('filesystems.disks.s3.secret');

        return is_string($bucket) && $bucket !== ''
            && is_string($key) && $key !== ''
            && is_string($secret) && $secret !== '';
    }

    public static function store(UploadedFile $file, string $directory, string $field = 'image'): string
    {
        $disk = self::disk();
        $previousLimit = (int) ini_get('max_execution_time');

        try {
            // S3 uploads from slower networks can exceed the default 30s PHP limit.
            if ($previousLimit > 0 && $previousLimit < 120) {
                set_time_limit(120);
            }

            // Do not send object ACL/visibility — many S3 buckets use "Bucket owner enforced".
            $path = Storage::disk($disk)->putFile($directory, $file);
        } catch (Throwable $exception) {
            Log::error('Image upload failed.', [
                'disk' => $disk,
                'directory' => $directory,
                'field' => $field,
                'error' => $exception->getMessage(),
            ]);

            throw ValidationException::withMessages([
                $field => self::friendlyUploadMessage($exception),
            ]);
        } finally {
            if ($previousLimit > 0) {
                set_time_limit($previousLimit);
            }
        }

        if (! is_string($path) || $path === '') {
            Log::error('Image upload returned an empty storage path.', [
                'disk' => $disk,
                'directory' => $directory,
                'field' => $field,
            ]);

            throw ValidationException::withMessages([
                $field => 'We could not save this photo right now. Please try again in a moment.',
            ]);
        }

        return self::publicUrl($disk, $path);
    }

    public static function replace(?string $existingPath, ?UploadedFile $file, string $directory, string $field = 'image'): ?string
    {
        if ($file === null) {
            return $existingPath;
        }

        // Upload the replacement first so a failed upload does not wipe the current image,
        // and so slow S3 deletes do not block the new write.
        $newPath = self::store($file, $directory, $field);
        self::delete($existingPath);

        return $newPath;
    }

    public static function sync(?string $existingPath, ?UploadedFile $file, string $directory, bool $remove = false, string $field = 'image'): ?string
    {
        if ($file !== null) {
            return self::replace($existingPath, $file, $directory, $field);
        }

        if ($remove) {
            self::delete($existingPath);

            return null;
        }

        return $existingPath;
    }

    public static function delete(?string $pathOrUrl): void
    {
        if (! $pathOrUrl || ! self::isManaged($pathOrUrl)) {
            return;
        }

        $key = self::toStorageKey($pathOrUrl);

        if ($key === '') {
            return;
        }

        // Avoid Storage::exists() round-trips — they can hang on slow S3 links.
        foreach (array_unique([self::disk(), 'public']) as $diskName) {
            try {
                Storage::disk($diskName)->delete($key);
            } catch (Throwable $exception) {
                Log::warning('Image delete skipped.', [
                    'disk' => $diskName,
                    'path' => $pathOrUrl,
                    'error' => $exception->getMessage(),
                ]);
            }
        }
    }

    public static function isManaged(?string $pathOrUrl): bool
    {
        if (! $pathOrUrl) {
            return false;
        }

        if (Str::contains($pathOrUrl, '/images/static/')) {
            return false;
        }

        if (! Str::startsWith($pathOrUrl, ['http://', 'https://'])) {
            return true;
        }

        $host = parse_url($pathOrUrl, PHP_URL_HOST);

        if (! is_string($host) || $host === '') {
            return false;
        }

        foreach (self::managedHosts() as $managedHost) {
            if (strcasecmp($host, $managedHost) === 0) {
                return true;
            }
        }

        return false;
    }

    /**
     * @return list<string>
     */
    public static function managedHosts(): array
    {
        $hosts = [];

        $appHost = parse_url((string) config('app.url'), PHP_URL_HOST);
        if (is_string($appHost) && $appHost !== '') {
            $hosts[] = $appHost;
        }

        foreach ([self::disk(), 'public', 's3'] as $disk) {
            $diskUrl = config("filesystems.disks.{$disk}.url");
            if (is_string($diskUrl) && $diskUrl !== '') {
                $diskHost = parse_url($diskUrl, PHP_URL_HOST);
                if (is_string($diskHost) && $diskHost !== '') {
                    $hosts[] = $diskHost;
                }
            }
        }

        $bucket = config('filesystems.disks.s3.bucket');
        $region = config('filesystems.disks.s3.region');

        if (is_string($bucket) && $bucket !== '') {
            $hosts[] = $bucket.'.s3.amazonaws.com';

            if (is_string($region) && $region !== '') {
                $hosts[] = $bucket.'.s3.'.$region.'.amazonaws.com';
            }
        }

        return array_values(array_unique($hosts));
    }

    public static function toStorageKey(string $pathOrUrl): string
    {
        if (! Str::startsWith($pathOrUrl, ['http://', 'https://'])) {
            $relative = Str::contains($pathOrUrl, '/storage/')
                ? Str::after($pathOrUrl, '/storage/')
                : $pathOrUrl;

            return ltrim($relative, '/');
        }

        $path = ltrim((string) parse_url($pathOrUrl, PHP_URL_PATH), '/');

        if (Str::startsWith($path, 'storage/')) {
            return Str::after($path, 'storage/');
        }

        return $path;
    }

    public static function publicUrl(string $disk, string $path): string
    {
        if ($path === '') {
            throw new RuntimeException('Cannot build a public URL for an empty storage path.');
        }

        $url = Storage::disk($disk)->url($path);

        if (Str::startsWith($url, ['http://', 'https://'])) {
            return $url;
        }

        $configuredUrl = config("filesystems.disks.{$disk}.url");

        if (is_string($configuredUrl) && $configuredUrl !== '') {
            return rtrim($configuredUrl, '/').'/'.ltrim($path, '/');
        }

        return url($url);
    }

    protected static function friendlyUploadMessage(Throwable $exception): string
    {
        $message = Str::lower($exception->getMessage());

        if (Str::contains($message, ['invalidaccesskeyid', 'access key id you provided does not exist'])) {
            return 'Photo could not be uploaded. Storage access keys look incorrect. Please ask your developer to update them.';
        }

        if (Str::contains($message, ['signaturedoesnotmatch', 'invalid signature'])) {
            return 'Photo could not be uploaded. Storage secret key looks incorrect. Please ask your developer to update it.';
        }

        if (Str::contains($message, ['nosuchbucket', 'specified bucket does not exist'])) {
            return 'Photo could not be uploaded. Storage bucket was not found. Please ask your developer to check the bucket name.';
        }

        if (Str::contains($message, ['accessdenied', '403', 'forbidden', 'not authorized'])) {
            return 'Photo could not be uploaded because storage permission was denied. Please ask your developer to check upload permissions.';
        }

        if (Str::contains($message, ['accesscontrollistnotsupported', 'bucket does not allow acls'])) {
            return 'Photo could not be uploaded because the storage bucket blocks object ACLs. Please ask your developer to update the upload settings.';
        }

        if (Str::contains($message, ['timed out', 'timeout', 'curl error 28', 'maximum execution time'])) {
            return 'Photo upload timed out while contacting storage. Please try a smaller image or check your internet connection and submit again.';
        }

        return 'We could not upload this photo right now. Please try a smaller JPG/PNG image and submit again.';
    }
}
