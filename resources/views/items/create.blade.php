@extends('layouts.app')

@section('title','Create Item')
@section('subtitle','Add a new inventory item')

@section('content')
  @include('items._form', [
    'item' => null,
    'categories' => $categories,
    'action' => route('items.store'),
    'method' => 'POST',
  ])
@endsection
