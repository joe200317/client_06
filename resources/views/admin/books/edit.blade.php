@extends('layouts.admin')

@section('title', 'Edit Book')
@section('heading', 'Edit Book')
@section('subheading', $book->title)

@section('content')
@include('admin.books._form', [
    'action' => route('admin.books.update', $book),
    'book' => $book,
    'method' => 'PUT',
])
@endsection
