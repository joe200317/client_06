@extends('layouts.admin')

@section('title', 'Add Testimonial')
@section('heading', 'Add Testimonial')
@section('subheading', 'Share a client success story')

@section('content')
@include('admin.testimonials._form', ['action' => route('admin.testimonials.store'), 'testimonial' => null])
@endsection
