@extends('admin.layout')
@section('title', 'Admin Dashboard page')
@section('content')
    <h2 class="text-center">Welcome {{Auth::user()->name}} to Dashboard Page</h2>
    <div class="grid grid-cols-4 gap-5 pt-5">
        <div class="border border-blue-500 p-2 rounded-md col-span-1">
            <h3>Products : {{count($products)}}</h3>
        </div>
        <div class="border border-blue-500 p-2 rounded-md col-span-1">
            <h3>Categories : {{count($categories)}}</h3>
        </div>
    </div>
@endsection