@extends('layouts.app')
@section('title','Edit Customer')
@section('subtitle','Update Customer')

@section('content')
@include('customers._form', [
  'customer' => $customer,
  'action' => route('customers.update', $customer),
  'method' => 'PUT'
])
@endsection
