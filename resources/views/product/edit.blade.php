@extends('admin.layout')
@section('title', 'Edit Product page')
@section('content')
<h2 class="text-center">Edit Product</h2>
<div class="flex justify-center items-center">
    @include('product.form')
</div>
@endsection