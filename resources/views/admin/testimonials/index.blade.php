@extends('layouts.admin')

@section('title', 'Testimonials')
@section('heading', 'Testimonials')
@section('subheading', 'Manage client feedback displayed on the site')

@section('content')
<div class="mb-5 flex justify-end">
    <a href="{{ route('admin.testimonials.create') }}" class="admin-btn">Add Testimonial</a>
</div>

@if ($testimonials->isEmpty())
    @include('admin.partials.empty-state', [
        'title' => 'No testimonials yet',
        'description' => 'You have not added any client feedback. Add a testimonial to show social proof on the website.',
        'action' => route('admin.testimonials.create'),
        'actionLabel' => 'Add Testimonial',
    ])
@else
    <div class="admin-card overflow-x-auto">
        <table class="min-w-full text-left text-sm">
            <thead class="border-b border-slate-200 text-slate-500">
                <tr>
                    <th class="px-2 py-3">Name</th>
                    <th class="px-2 py-3">Role</th>
                    <th class="px-2 py-3">Rating</th>
                    <th class="px-2 py-3">Status</th>
                    <th class="px-2 py-3">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($testimonials as $testimonial)
                    <tr class="border-b border-slate-100">
                        <td class="px-2 py-3 font-medium">{{ $testimonial->name }}</td>
                        <td class="px-2 py-3">{{ $testimonial->role ?? '—' }}</td>
                        <td class="px-2 py-3">{{ $testimonial->rating }}/5</td>
                        <td class="px-2 py-3">@include('admin.partials.status-badge', ['active' => $testimonial->is_active])</td>
                        <td class="px-2 py-3">
                            <div class="flex flex-wrap gap-2">
                                <a href="{{ route('admin.testimonials.edit', $testimonial) }}" class="admin-btn-outline">Edit</a>
                                <form method="POST" action="{{ route('admin.testimonials.destroy', $testimonial) }}" data-confirm="Delete this testimonial?" data-loading-text="Deleting testimonial…">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="admin-btn-outline text-red-600">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <div class="mt-4">{{ $testimonials->links() }}</div>
    </div>
@endif
@endsection
