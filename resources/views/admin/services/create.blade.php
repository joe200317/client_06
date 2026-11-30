@extends('layouts.admin')

@section('title', 'Add Service')
@section('heading', 'Add Service')
@section('subheading', 'Create a new program for the website')

@section('content')
@include('admin.services._form', ['action' => route('admin.services.store'), 'service' => null])
@endsection
