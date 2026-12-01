@extends('layouts.admin')

@section('title', 'Services')
@section('heading', 'Services')
@section('subheading', 'Manage programs shown on the website')

@section('content')
<div class="mb-5 flex justify-end">
    <a href="{{ route('admin.services.create') }}" class="admin-btn">Add Service</a>
</div>

@if ($services->isEmpty())
    @include('admin.partials.empty-state', [
        'title' => 'No services yet',
        'description' => 'You have not added any programs. Create your first service to show it on the website.',
        'action' => route('admin.services.create'),
        'actionLabel' => 'Add Service',
    ])
@else
    <div class="admin-card overflow-x-auto">
        <table class="min-w-full text-left text-sm">
            <thead class="border-b border-slate-200 text-slate-500">
                <tr>
                    <th class="px-2 py-3">Title</th>
                    <th class="px-2 py-3">Order</th>
                    <th class="px-2 py-3">Status</th>
                    <th class="px-2 py-3">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($services as $service)
                    <tr class="border-b border-slate-100">
                        <td class="px-2 py-3 font-medium">{{ $service->title }}</td>
                        <td class="px-2 py-3">{{ $service->sort_order }}</td>
                        <td class="px-2 py-3">@include('admin.partials.status-badge', ['active' => $service->is_active])</td>
                        <td class="px-2 py-3">
                            <div class="flex flex-wrap gap-2">
                                <a href="{{ route('admin.services.edit', $service) }}" class="admin-btn-outline">Edit</a>
                                <form method="POST" action="{{ route('admin.services.destroy', $service) }}" data-confirm="Delete this service?" data-loading-text="Deleting service…">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="admin-btn-outline text-red-600">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <div class="mt-4">{{ $services->links() }}</div>
    </div>
@endif
@endsection
