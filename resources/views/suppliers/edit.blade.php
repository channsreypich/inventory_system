@extends('layouts.app')
@section('title','Edit Supplier')
@section('subtitle','Update Supplier')

@section('content')
  @include('suppliers._form', ['supplier' => $supplier, 'action' => $action, 'method' => $method])
@endsection
