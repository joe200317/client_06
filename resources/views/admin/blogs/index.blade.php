@extends('layouts.admin')

@section('title', 'Blogs')
@section('heading', 'Blogs')
@section('subheading', 'Manage blog posts and insights')

@section('content')
<div class="mb-5 flex justify-end">
    <a href="{{ route('admin.blogs.create') }}" class="admin-btn">Add Blog Post</a>
</div>

<div class="admin-card overflow-x-auto">
    <table class="min-w-full text-left text-sm">
        <thead class="border-b border-slate-200 text-slate-500">
            <tr>
                <th class="px-2 py-3">Title</th>
                <th class="px-2 py-3">Category</th>
                <th class="px-2 py-3">Published</th>
                <th class="px-2 py-3">Status</th>
                <th class="px-2 py-3">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($blogs as $blog)
                <tr class="border-b border-slate-100">
                    <td class="px-2 py-3 font-medium">{{ $blog->title }}</td>
                    <td class="px-2 py-3">{{ $blog->category ?? '—' }}</td>
                    <td class="px-2 py-3">{{ $blog->published_at?->format('d M Y') ?? '—' }}</td>
                    <td class="px-2 py-3">@include('admin.partials.status-badge', ['active' => $blog->is_published])</td>
                    <td class="px-2 py-3">
                        <div class="flex gap-2">
                            <a href="{{ route('admin.blogs.edit', $blog) }}" class="admin-btn-outline">Edit</a>
                            <form method="POST" action="{{ route('admin.blogs.destroy', $blog) }}" onsubmit="return confirm('Delete this blog post?')">
                                @csrf @method('DELETE')
                                <button class="admin-btn-outline text-red-600">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
    <div class="mt-4">{{ $blogs->links() }}</div>
</div>
@endsection
