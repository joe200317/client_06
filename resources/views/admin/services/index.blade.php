@extends('layouts.admin')

@section('title', 'Services')
@section('heading', 'Services')
@section('subheading', 'Manage programs shown on the website')

@section('content')
<div class="mb-5 flex justify-end">
    <a href="{{ route('admin.services.create') }}" class="admin-btn">Add Service</a>
</div>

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
                        <div class="flex gap-2">
                            <a href="{{ route('admin.services.edit', $service) }}" class="admin-btn-outline">Edit</a>
                            <form method="POST" action="{{ route('admin.services.destroy', $service) }}" onsubmit="return confirm('Delete this service?')">
                                @csrf @method('DELETE')
                                <button class="admin-btn-outline text-red-600">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
    <div class="mt-4">{{ $services->links() }}</div>
</div>
@endsection
