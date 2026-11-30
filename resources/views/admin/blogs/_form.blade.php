@php
    $blog = $blog ?? null;
    $method = $method ?? 'POST';
@endphp

<form method="POST" action="{{ $action }}" enctype="multipart/form-data" class="admin-card max-w-3xl space-y-5">
    @csrf
    @if ($method !== 'POST')
        @method($method)
    @endif

    <div>
        <label class="mb-1 block text-sm font-medium">Title</label>
        <input type="text" name="title" value="{{ old('title', $blog?->title) }}" class="admin-input" required>
    </div>
    <div>
        <label class="mb-1 block text-sm font-medium">Slug (optional)</label>
        <input type="text" name="slug" value="{{ old('slug', $blog?->slug) }}" class="admin-input">
    </div>
    <div class="grid gap-4 sm:grid-cols-2">
        <div>
            <label class="mb-1 block text-sm font-medium">Category</label>
            <input type="text" name="category" value="{{ old('category', $blog?->category) }}" class="admin-input">
        </div>
        <div>
            <label class="mb-1 block text-sm font-medium">Author</label>
            <input type="text" name="author" value="{{ old('author', $blog?->author ?? 'Mind Training') }}" class="admin-input">
        </div>
    </div>
    <div>
        <label class="mb-1 block text-sm font-medium">Excerpt</label>
        <textarea name="excerpt" rows="3" class="admin-input" required>{{ old('excerpt', $blog?->excerpt) }}</textarea>
    </div>
    <div>
        <label class="mb-1 block text-sm font-medium">Content</label>
        <textarea name="content" rows="10" class="admin-input" required>{{ old('content', $blog?->content) }}</textarea>
    </div>
    <div class="grid gap-4 sm:grid-cols-2">
        <div>
            <label class="mb-1 block text-sm font-medium">Published At</label>
            <input type="datetime-local" name="published_at" value="{{ old('published_at', optional($blog?->published_at)->format('Y-m-d\TH:i')) }}" class="admin-input">
        </div>
        <div>
            <label class="mb-1 block text-sm font-medium">Image</label>
            <input type="file" name="image" accept="image/*" class="admin-input">
            @if ($blog?->image_url)
                <img src="{{ $blog->image_url }}" alt="" class="mt-3 h-24 rounded-lg object-cover">
            @endif
        </div>
    </div>
    <label class="flex items-center gap-2 text-sm">
        <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $blog?->is_published ?? true))>
        Published
    </label>
    <div class="flex gap-3">
        <button type="submit" class="admin-btn">Save Blog</button>
        <a href="{{ route('admin.blogs.index') }}" class="admin-btn-outline">Cancel</a>
    </div>
</form>
