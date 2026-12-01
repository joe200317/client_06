@extends('layouts.admin')

@section('title', 'Change Password')
@section('heading', 'Change Password')
@section('subheading', 'Update the password for your logged-in admin account')

@section('content')
<form method="POST" action="{{ route('admin.password.update') }}" class="admin-card max-w-xl space-y-5" data-loading-text="Updating password…">
    @csrf
    @method('PUT')

    @include('admin.partials.password-field', [
        'name' => 'current_password',
        'label' => 'Current Password',
        'autocomplete' => 'current-password',
    ])
    @include('admin.partials.password-field', [
        'name' => 'password',
        'label' => 'New Password',
        'autocomplete' => 'new-password',
    ])
    @include('admin.partials.password-field', [
        'name' => 'password_confirmation',
        'label' => 'Confirm New Password',
        'id' => 'password_confirmation',
        'autocomplete' => 'new-password',
    ])

    <button type="submit" class="admin-btn">Update Password</button>
</form>
@endsection
