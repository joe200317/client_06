@extends('layouts.admin')

@section('title', 'Edit Testimonial')
@section('heading', 'Edit Testimonial')
@section('subheading', $testimonial->name)

@section('content')
@include('admin.testimonials._form', [
    'action' => route('admin.testimonials.update', $testimonial),
    'testimonial' => $testimonial,
    'method' => 'PUT',
])
@endsection
