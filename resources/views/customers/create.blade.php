@extends('layouts.app')
@section('title','New Customer')
@section('subtitle','Create Customer')

@section('content')
@include('customers._form', [
  'customer' => null,
  'action' => route('customers.store'),
  'method' => 'POST'
])
@endsection
