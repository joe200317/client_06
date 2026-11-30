@extends('layouts.admin')

@section('title', 'Add Gallery Image')
@section('heading', 'Add Gallery Image')
@section('subheading', 'Upload a new training moment')

@section('content')
@include('admin.gallery._form', ['action' => route('admin.gallery.store'), 'item' => null])
@endsection
