@extends('admin.layout')
@section('title', 'Create Category page')
@section('content')
<h2 class="text-center">Create Category</h2>
<div class="flex justify-center items-center ">
    <form action="{{route('categories.store')}}" method="POST" class="w-[50%]" mx-auto>
        @csrf
        <label for="">Category Name</label>
        <input type="text" name="name" class="" value="{{old('name')}}">
        @error('name')
            <span class="text-red-500">{{ $message }}</span>
        @enderror
        <button class="bg-blue-500 text-white rounded-md p-2 block mx-auto mt-2">Update</button>
    </form>
</div>
@endsection