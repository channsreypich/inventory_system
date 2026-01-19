@extends('layouts.app')
@section('title','New Supplier')
@section('subtitle','Create Supplier')

@section('content')
  @include('suppliers._form', ['supplier' => $supplier, 'action' => $action, 'method' => $method])
@endsection
