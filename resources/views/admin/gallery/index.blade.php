@extends('layouts.admin')

@section('title', 'Gallery')
@section('heading', 'Gallery')
@section('subheading', 'Manage training program photos')

@section('content')
<div class="mb-5 flex justify-end">
    <a href="{{ route('admin.gallery.create') }}" class="admin-btn">Add Image</a>
</div>

@if ($items->isEmpty())
    @include('admin.partials.empty-state', [
        'title' => 'No gallery images yet',
        'description' => 'You have not uploaded any gallery photos. Add images from your programs to showcase moments.',
        'action' => route('admin.gallery.create'),
        'actionLabel' => 'Add Image',
    ])
@else
    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
        @foreach ($items as $item)
            <div class="admin-card overflow-hidden p-0">
                <img src="{{ $item->image_url }}" alt="{{ $item->title }}" class="aspect-[4/3] w-full object-cover">
                <div class="p-4">
                    <p class="font-medium">{{ $item->title }}</p>
                    <p class="mt-1 text-xs text-slate-500">{{ $item->category ?? 'General' }}</p>
                    <div class="mt-3 flex flex-wrap gap-2">
                        <a href="{{ route('admin.gallery.edit', $item) }}" class="admin-btn-outline">Edit</a>
                        <form method="POST" action="{{ route('admin.gallery.destroy', $item) }}" data-confirm="Delete this image?" data-loading-text="Deleting image…">
                            @csrf @method('DELETE')
                            <button type="submit" class="admin-btn-outline text-red-600">Delete</button>
                        </form>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
    <div class="mt-4">{{ $items->links() }}</div>
@endif
@endsection
