@php
    $item = $item ?? null;
    $method = $method ?? 'POST';
@endphp

<form method="POST" action="{{ $action }}" enctype="multipart/form-data" class="admin-card max-w-3xl space-y-5" data-loading-text="Saving image…">
    @csrf
    @if ($method !== 'POST')
        @method($method)
    @endif

    <div>
        <label class="mb-1 block text-sm font-medium">Title</label>
        <input type="text" name="title" value="{{ old('title', $item?->title) }}" class="admin-input" required>
    </div>
    <div>
        <label class="mb-1 block text-sm font-medium">Caption</label>
        <input type="text" name="caption" value="{{ old('caption', $item?->caption) }}" class="admin-input">
    </div>
    <div class="grid gap-4 sm:grid-cols-2">
        <div>
            <label class="mb-1 block text-sm font-medium">Category</label>
            <input type="text" name="category" value="{{ old('category', $item?->category) }}" class="admin-input">
        </div>
        <div>
            <label class="mb-1 block text-sm font-medium">Sort Order</label>
            <input type="number" name="sort_order" value="{{ old('sort_order', $item?->sort_order ?? 0) }}" class="admin-input" min="0">
        </div>
    </div>
    <div>
        @include('admin.partials.image-field', [
            'name' => 'image',
            'label' => 'Image',
            'currentUrl' => $item?->image_url,
            'required' => ! $item,
            'maxKb' => 5120,
            'previewClass' => 'h-48 w-full object-cover',
        ])
    </div>
    <label class="flex items-center gap-2 text-sm">
        <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $item?->is_active ?? true))>
        Active / Visible on website
    </label>
    <div class="flex gap-3">
        <button type="submit" class="admin-btn">Save Image</button>
        <a href="{{ route('admin.gallery.index') }}" class="admin-btn-outline">Cancel</a>
    </div>
</form>
