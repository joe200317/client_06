@extends('layouts.admin')

@section('title', 'Add Book')
@section('heading', 'Add Book')
@section('subheading', 'Add a new book resource')

@section('content')
@include('admin.books._form', ['action' => route('admin.books.store'), 'book' => null])
@endsection
