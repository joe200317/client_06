@extends('layouts.admin')

@section('title', 'Edit Blog')
@section('heading', 'Edit Blog Post')
@section('subheading', $blog->title)

@section('content')
@include('admin.blogs._form', [
    'action' => route('admin.blogs.update', $blog),
    'blog' => $blog,
    'method' => 'PUT',
])
@endsection
