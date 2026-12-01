<?php

namespace Tests\Feature;

use App\Models\Service;
use App\Models\User;
use App\Support\ImageUpload;
use Database\Seeders\ContentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ImageUploadTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_image_uploads_are_stored_on_s3_as_public_urls(): void
    {
        Storage::fake('s3');
        config(['filesystems.uploads' => 's3']);

        $this->seed(ContentSeeder::class);
        $admin = User::where('email', 'admin@mindtraining.in')->firstOrFail();

        $file = UploadedFile::fake()->create('leadership.jpg', 120, 'image/jpeg');

        $this->actingAs($admin)
            ->post(route('admin.services.store'), [
                'title' => 'Leadership Focus Lab',
                'slug' => 'leadership-focus-lab',
                'short_description' => 'A focused program for leadership teams.',
                'description' => 'Detailed program description for leadership focus training.',
                'sort_order' => 1,
                'is_active' => 1,
                'image' => $file,
            ])
            ->assertRedirect(route('admin.services.index'));

        $service = Service::query()->where('slug', 'leadership-focus-lab')->firstOrFail();

        $this->assertNotNull($service->image);
        $this->assertTrue(str_starts_with($service->image, 'http://') || str_starts_with($service->image, 'https://'));
        $this->assertSame($service->image, $service->image_url);
        $this->assertStringContainsString('services/', $service->image);

        $key = ImageUpload::toStorageKey($service->image);
        Storage::disk('s3')->assertExists($key);
    }

    public function test_image_upload_falls_back_to_public_disk_when_s3_is_not_configured(): void
    {
        Storage::fake('public');
        config([
            'filesystems.uploads' => 's3',
            'filesystems.disks.s3.bucket' => '',
            'filesystems.disks.s3.key' => '',
            'filesystems.disks.s3.secret' => '',
        ]);

        $this->assertSame('public', ImageUpload::disk());

        $url = ImageUpload::store(
            UploadedFile::fake()->create('fallback.jpg', 80, 'image/jpeg'),
            'services'
        );

        $this->assertTrue(str_starts_with($url, 'http://') || str_starts_with($url, 'https://'));
        Storage::disk('public')->assertExists(ImageUpload::toStorageKey($url));
    }
}
