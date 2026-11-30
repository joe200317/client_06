@php
    $service = $service ?? null;
    $method = $method ?? 'POST';
@endphp

<form method="POST" action="{{ $action }}" enctype="multipart/form-data" class="admin-card max-w-3xl space-y-5">
    @csrf
    @if ($method !== 'POST')
        @method($method)
    @endif

    <div>
        <label class="mb-1 block text-sm font-medium">Title</label>
        <input type="text" name="title" value="{{ old('title', $service?->title) }}" class="admin-input" required>
    </div>
    <div>
        <label class="mb-1 block text-sm font-medium">Slug (optional)</label>
        <input type="text" name="slug" value="{{ old('slug', $service?->slug) }}" class="admin-input" placeholder="auto-generated-from-title">
    </div>
    <div>
        <label class="mb-1 block text-sm font-medium">Short Description</label>
        <textarea name="short_description" rows="3" class="admin-input" required>{{ old('short_description', $service?->short_description) }}</textarea>
    </div>
    <div>
        <label class="mb-1 block text-sm font-medium">Full Description</label>
        <textarea name="description" rows="8" class="admin-input" required>{{ old('description', $service?->description) }}</textarea>
    </div>
    <div class="grid gap-4 sm:grid-cols-2">
        <div>
            <label class="mb-1 block text-sm font-medium">Sort Order</label>
            <input type="number" name="sort_order" value="{{ old('sort_order', $service?->sort_order ?? 0) }}" class="admin-input" min="0">
        </div>
        <div>
            <label class="mb-1 block text-sm font-medium">Image</label>
            <input type="file" name="image" accept="image/*" class="admin-input">
            @if ($service?->image_url)
                <img src="{{ $service->image_url }}" alt="" class="mt-3 h-24 rounded-lg object-cover">
            @endif
        </div>
    </div>
    <label class="flex items-center gap-2 text-sm">
        <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $service?->is_active ?? true))>
        Active / Visible on website
    </label>
    <div class="flex gap-3">
        <button type="submit" class="admin-btn">Save Service</button>
        <a href="{{ route('admin.services.index') }}" class="admin-btn-outline">Cancel</a>
    </div>
</form>
