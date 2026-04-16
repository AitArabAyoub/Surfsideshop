@extends('layouts.app')
@section('title','Cart Page')
@section('content')
<div class="container">
    <div class="flex justify-between items-center p-5">
        <h2 class="text-2xl">Cart Page</h2>
        <a href="{{route('home')}}" class="bg-blue-500 rounded-md text-white p-2">Back Home</a>
    </div>
    <div class="">
        <table class="w-full">
            <thead>
                <tr class="border-b">
                    <th>Id</th>
                    <th>Title</th>
                    <th>Image</th>
                    <th>Quantity</th>
                    <th>Price</th>
                    <th>Subtotal</th>
                    <th>Delete</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($cart as $id => $item)
                    <tr class="border-b">
                        <td class="text-center p-2">{{$item['id']}}</td>
                        <td class="text-center">{{$item['title']}}</td>
                        <td class="flex justify-center items-center p-2">
                            <img src="{{ asset('storage/' .$item['image']) }}" class="w-20 h-20 object-cover" alt="">
                        </td>
                        <td class="text-center p-2 ">
                            <form action="{{route('cart.update',$item['id'])}}" method="POST" class="flex justify-center items-center">
                                @csrf
                                @method('PUT')
                                <input type="number" class="border p-2 rounded-md" name="quantity" value="{{$item['quantity']}}">
                                <button type="submit" class="bg-yellow-500  text-white p-2 rounded cursor-pointer">
                                    Update
                                </button>
                            </form>
                        </td>
                        <td class="text-center">{{$item['price']}}$</td>
                        <td class="text-center">{{$item['price'] * $item['quantity']}}$</td>
                        <td >
                            <div class="flex justify-center items-center">
                                <form action="{{ route('cart.remove', $item['id']) }}" method="POST" 
                                    onsubmit="return confirm('Are you sure you want to delete {{ $item['title'] }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="bg-red-500  text-white p-2 rounded cursor-pointer">
                                        Delete
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td class="text-center p-3" colspan="7">No Product In Your Cart</td>
                    </tr>
                @endforelse
                    <tr class="border-b">
                        <td colspan="7" class="text-end text-xl font-bold p-2">Total :  {{$total}}$</td>
                    </tr>
                    <tr class="">
                        <td class="p-2" colspan="6">
                            <form action="{{ route('cart.clear') }}" method="POST">
                                @csrf
                                <button class="bg-red-500 text-white p-2 rounded">
                                    Clear Cart
                                </button>
                            </form>
                        </td>
                    </tr>
            </tbody>
        </table>
    </div>
</div>
@endsection