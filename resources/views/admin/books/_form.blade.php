@php
    $book = $book ?? null;
    $method = $method ?? 'POST';
@endphp

<form method="POST" action="{{ $action }}" enctype="multipart/form-data" class="admin-card max-w-3xl space-y-5" data-loading-text="Saving book…">
    @csrf
    @if ($method !== 'POST')
        @method($method)
    @endif

    <div>
        <label class="mb-1 block text-sm font-medium">Title</label>
        <input type="text" name="title" value="{{ old('title', $book?->title) }}" class="admin-input" required>
    </div>
    <div class="grid gap-4 sm:grid-cols-2">
        <div>
            <label class="mb-1 block text-sm font-medium">Slug (optional)</label>
            <input type="text" name="slug" value="{{ old('slug', $book?->slug) }}" class="admin-input">
        </div>
        <div>
            <label class="mb-1 block text-sm font-medium">Author</label>
            <input type="text" name="author" value="{{ old('author', $book?->author) }}" class="admin-input">
        </div>
    </div>
    <div>
        <label class="mb-1 block text-sm font-medium">Description</label>
        <textarea name="description" rows="8" class="admin-input" required>{{ old('description', $book?->description) }}</textarea>
    </div>
    <div class="grid gap-4 sm:grid-cols-2">
        <div>
            <label class="mb-1 block text-sm font-medium">Price (INR)</label>
            <input type="number" step="0.01" name="price" value="{{ old('price', $book?->price) }}" class="admin-input" min="0">
        </div>
        <div>
            <label class="mb-1 block text-sm font-medium">Purchase URL</label>
            <input type="url" name="purchase_url" value="{{ old('purchase_url', $book?->purchase_url) }}" class="admin-input">
        </div>
    </div>
    <div class="grid gap-4 sm:grid-cols-2">
        <div>
            <label class="mb-1 block text-sm font-medium">Sort Order</label>
            <input type="number" name="sort_order" value="{{ old('sort_order', $book?->sort_order ?? 0) }}" class="admin-input" min="0">
        </div>
        <div>
            @include('admin.partials.image-field', [
                'name' => 'cover_image',
                'label' => 'Cover Image',
                'currentUrl' => $book?->cover_image_url,
                'maxKb' => 4096,
                'previewClass' => 'h-44 w-full object-cover',
            ])
        </div>
    </div>
    <label class="flex items-center gap-2 text-sm">
        <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $book?->is_active ?? true))>
        Active / Visible on website
    </label>
    <div class="flex gap-3">
        <button type="submit" class="admin-btn">Save Book</button>
        <a href="{{ route('admin.books.index') }}" class="admin-btn-outline">Cancel</a>
    </div>
</form>
