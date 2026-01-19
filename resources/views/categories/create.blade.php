@extends('layouts.app')
@section('title','New Category')
@section('subtitle','Create Category')

@section('content')
@include('categories._form', [
  'action' => route('categories.store'),
  'method' => 'POST',
  'category' => null
])
@endsection
