@extends('layouts.app')
@section('title', 'Product page')
@section('content')
<div class="container">
    <div class="grid grid-cols-4 gap-5 p-5">
        <div class="col-span-2">
            <img src="{{asset('storage/' . $product->image)}}" alt="">
        </div>
        <div class="col-span-2 flex flex-col justify-center">
            <h2 class="text-2xl font-bold mb-3">
                {{$product->name}}
            </h2>
            <h2 class="my-3" >Price : <span class="badge-blue">${{$product->price}}</span></h2>
            <span>Category : <span class="badge-yellow">{{$product->category->name}}</span></span>
            <p class="my-3 text-gray-500">{{$product->description}}</p>
            <form action="{{route('cart.add',$product->id)}}" method="POST">
                @csrf
                <button class="flex items-center gap-3 bg-black p-3 text-white cursor-pointer transition-all duration-300 hover:scale-110">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 1 0-7.5 0v4.5m11.356-1.993 1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 0 1-1.12-1.243l1.264-12A1.125 1.125 0 0 1 5.513 7.5h12.974c.576 0 1.059.435 1.119 1.007ZM8.625 10.5a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm7.5 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z" />
                    </svg>
                    Add To Cart
                    
                </button>
            </form>
        </div>
    </div>
</div>
@endsection