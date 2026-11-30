@extends('layouts.admin')

@section('title', 'Add Blog')
@section('heading', 'Add Blog Post')
@section('subheading', 'Publish a new insight')

@section('content')
@include('admin.blogs._form', ['action' => route('admin.blogs.store'), 'blog' => null])
@endsection
