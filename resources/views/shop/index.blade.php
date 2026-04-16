@extends('layouts.app')
@section('title', 'Shop page')
@section('content')
<div class="container">
    <div class="grid grid-cols-4 gap-5 pt-10">
        <div class="col-span-1">
            <form  method="GET">
                @csrf
                <h2 class="text-2xl font-bold mb-3">Name Product</h2>
                <input type="text" name="name" value="{{Request::input('name')}}">
                <h2 class="text-2xl font-bold my-3">Categories</h2>
                @foreach ($categories as $item)
                <div class="flex gap-5 items-center">
                    <input @checked(in_array($item->id,Request::input('categories') ?? [])) type="checkbox" name="categories[]" value="{{$item->id}}" class="w-4! h-4! shrink-0">
                    <label class="flex-1" for="">{{$item->name}}</label>
                </div>
                @endforeach
                <h2 class="text-2xl font-bold my-3">Price</h2>
                <label for="" value="{{Request::input('minprice')}}">Min</label>
                <input type="number" name="minprice" value="{{  Request::input('minprice') }}">
                <label for="">Max</label>
                <input type="number" name="maxprice" value="{{ old('maxprice', Request::input('maxprice')) }}">
                <div class="mt-3">
                    <button type="submit" class="btn-blue">Filter</button>
                    <a href="{{route('shop.index')}}" type="submit" class="btn-blue">Reset</a>
                </div>
            </form>
        </div>
        <div class="col-span-3 grid grid-cols-4 gap-5">
            @forelse ($products as $item)
                <div class="col-span-1">
                    @include('components.product')
                </div>
            @empty
                <h2 class=""> No Product Found</h2>
            @endforelse
        </div>
    </div>
</div>
@endsection