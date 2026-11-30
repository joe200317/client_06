@extends('layouts.admin')

@section('title', 'Books')
@section('heading', 'Books')
@section('subheading', 'Manage books and reading resources')

@section('content')
<div class="mb-5 flex justify-end">
    <a href="{{ route('admin.books.create') }}" class="admin-btn">Add Book</a>
</div>

<div class="admin-card overflow-x-auto">
    <table class="min-w-full text-left text-sm">
        <thead class="border-b border-slate-200 text-slate-500">
            <tr>
                <th class="px-2 py-3">Title</th>
                <th class="px-2 py-3">Author</th>
                <th class="px-2 py-3">Price</th>
                <th class="px-2 py-3">Status</th>
                <th class="px-2 py-3">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($books as $book)
                <tr class="border-b border-slate-100">
                    <td class="px-2 py-3 font-medium">{{ $book->title }}</td>
                    <td class="px-2 py-3">{{ $book->author ?? '—' }}</td>
                    <td class="px-2 py-3">{{ $book->price ? '₹'.number_format($book->price, 0) : '—' }}</td>
                    <td class="px-2 py-3">@include('admin.partials.status-badge', ['active' => $book->is_active])</td>
                    <td class="px-2 py-3">
                        <div class="flex gap-2">
                            <a href="{{ route('admin.books.edit', $book) }}" class="admin-btn-outline">Edit</a>
                            <form method="POST" action="{{ route('admin.books.destroy', $book) }}" onsubmit="return confirm('Delete this book?')">
                                @csrf @method('DELETE')
                                <button class="admin-btn-outline text-red-600">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
    <div class="mt-4">{{ $books->links() }}</div>
</div>
@endsection
