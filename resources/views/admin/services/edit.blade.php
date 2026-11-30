@extends('layouts.admin')

@section('title', 'Edit Service')
@section('heading', 'Edit Service')
@section('subheading', $service->title)

@section('content')
@include('admin.services._form', [
    'action' => route('admin.services.update', $service),
    'service' => $service,
    'method' => 'PUT',
])
@endsection
