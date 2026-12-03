@extends('layouts.admin')

@section('title', 'Contacts')
@section('heading', 'Contact Submissions')
@section('subheading', 'Messages received from the website contact form')

@section('content')
@if ($contacts->isEmpty())
    @include('admin.partials.empty-state', [
        'title' => 'No contact messages yet',
        'description' => 'No one has submitted the contact form yet. New messages will appear here automatically.',
    ])
@else
    <div class="admin-card overflow-x-auto">
        <table class="min-w-full text-left text-sm">
            <thead class="border-b border-slate-200 text-slate-500">
                <tr>
                    <th class="px-2 py-3">Name</th>
                    <th class="px-2 py-3">Email</th>
                    <th class="px-2 py-3">Mobile</th>
                    <th class="px-2 py-3">Program</th>
                    <th class="px-2 py-3">Date</th>
                    <th class="px-2 py-3">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($contacts as $contact)
                    <tr class="border-b border-slate-100 {{ $contact->is_read ? '' : 'bg-gold-50/40' }}">
                        <td class="px-2 py-3 font-medium">
                            {{ $contact->name }}
                            @unless ($contact->is_read)
                                <span class="ml-1 rounded bg-gold-100 px-1.5 py-0.5 text-[10px] uppercase text-gold-700">New</span>
                            @endunless
                        </td>
                        <td class="px-2 py-3">{{ $contact->email }}</td>
                        <td class="px-2 py-3">{{ $contact->mobile ?? '—' }}</td>
                        <td class="px-2 py-3">{{ $contact->program ?? '—' }}</td>
                        <td class="px-2 py-3">{{ \App\Support\AppDateTime::dateTime($contact->created_at) }}</td>
                        <td class="px-2 py-3">
                            <div class="flex flex-wrap gap-2">
                                <a href="{{ route('admin.contacts.show', $contact) }}" class="admin-btn-outline">View</a>
                                <form method="POST" action="{{ route('admin.contacts.destroy', $contact) }}" data-confirm="Delete this message?" data-loading-text="Deleting message…">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="admin-btn-outline text-red-600">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <div class="mt-4">{{ $contacts->links() }}</div>
    </div>
@endif
@endsection
