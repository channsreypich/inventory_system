@extends('layouts.app')
@section('title','Edit Category')
@section('subtitle','Update Category')

@section('content')
@include('categories._form', [
  'action' => route('categories.update', $category),
  'method' => 'PUT',
  'category' => $category
])
@endsection
