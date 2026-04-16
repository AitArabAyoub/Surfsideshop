@extends('admin.layout')
@section('title', 'Create Product page')
@section('content')
<h2 class="text-center">Create Product</h2>
<div class="flex justify-center items-center">
    @include('product.form')
</div>
@endsection