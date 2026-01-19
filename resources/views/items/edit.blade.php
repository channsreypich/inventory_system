@extends('layouts.app')

@section('title','Edit Item')
@section('subtitle','Update inventory item')

@section('content')
  @include('items._form', [
    'item' => $item,
    'categories' => $categories,
    'action' => route('items.update', $item),
    'method' => 'PUT',
  ])
@endsection
