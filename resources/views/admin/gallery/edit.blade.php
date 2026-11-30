@extends('layouts.admin')

@section('title', 'Edit Gallery Image')
@section('heading', 'Edit Gallery Image')
@section('subheading', $item->title)

@section('content')
@include('admin.gallery._form', [
    'action' => route('admin.gallery.update', $item),
    'item' => $item,
    'method' => 'PUT',
])
@endsection
