@php
    $testimonial = $testimonial ?? null;
    $method = $method ?? 'POST';
@endphp

<form method="POST" action="{{ $action }}" enctype="multipart/form-data" class="admin-card max-w-3xl space-y-5">
    @csrf
    @if ($method !== 'POST')
        @method($method)
    @endif

    <div class="grid gap-4 sm:grid-cols-2">
        <div>
            <label class="mb-1 block text-sm font-medium">Name</label>
            <input type="text" name="name" value="{{ old('name', $testimonial?->name) }}" class="admin-input" required>
        </div>
        <div>
            <label class="mb-1 block text-sm font-medium">Role</label>
            <input type="text" name="role" value="{{ old('role', $testimonial?->role) }}" class="admin-input">
        </div>
    </div>
    <div class="grid gap-4 sm:grid-cols-2">
        <div>
            <label class="mb-1 block text-sm font-medium">Company</label>
            <input type="text" name="company" value="{{ old('company', $testimonial?->company) }}" class="admin-input">
        </div>
        <div>
            <label class="mb-1 block text-sm font-medium">Rating (1-5)</label>
            <input type="number" name="rating" min="1" max="5" value="{{ old('rating', $testimonial?->rating ?? 5) }}" class="admin-input">
        </div>
    </div>
    <div>
        <label class="mb-1 block text-sm font-medium">Quote</label>
        <textarea name="quote" rows="5" class="admin-input" required>{{ old('quote', $testimonial?->quote) }}</textarea>
    </div>
    <div class="grid gap-4 sm:grid-cols-2">
        <div>
            <label class="mb-1 block text-sm font-medium">Sort Order</label>
            <input type="number" name="sort_order" value="{{ old('sort_order', $testimonial?->sort_order ?? 0) }}" class="admin-input" min="0">
        </div>
        <div>
            <label class="mb-1 block text-sm font-medium">Photo</label>
            <input type="file" name="image" accept="image/*" class="admin-input">
            @if ($testimonial?->image_url)
                <img src="{{ $testimonial->image_url }}" alt="" class="mt-3 h-16 w-16 rounded-full object-cover">
            @endif
        </div>
    </div>
    <label class="flex items-center gap-2 text-sm">
        <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $testimonial?->is_active ?? true))>
        Active / Visible on website
    </label>
    <div class="flex gap-3">
        <button type="submit" class="admin-btn">Save Testimonial</button>
        <a href="{{ route('admin.testimonials.index') }}" class="admin-btn-outline">Cancel</a>
    </div>
</form>
