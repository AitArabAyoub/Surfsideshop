<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title')</title>
    @vite(['resources/css/app.css','resources/js/app.js'])
</head>
<body>
<div class="grid grid-cols-4">
    <div class="col-span-1 p-5 bg-[#e3e6f3] min-h-screen">
        <a href="{{route('home')}}" class="block mb-5">
            <img src="{{ asset('images/logo.png') }}" alt="Logo">
        </a>
        <nav class="flex flex-col justify-center">
            <a href="{{route('dashboard')}}" class="p-2 border rounded-md mb-2 w-fit">Dashboard</a>
            <a href="{{route('products.create')}}" class="p-2 border rounded-md mb-2 w-fit">Create Product</a>
            <a href="{{route('products.index')}}" class="p-2 border rounded-md mb-2 w-fit">Products</a>
            <a href="{{route('categories.create')}}" class="p-2 border rounded-md mb-2 w-fit">Create Category</a>
            <a href="{{route('categories.index')}}" class="p-2 border rounded-md mb-2 w-fit">Categories</a>
        </nav>
    </div>
    <div class="col-span-3">
                @if(session('success'))
            <div class="bg-green-200 p-2 rounded-md fixed bottom-10 right-10">
                {{session('success')}}
            </div>
        @endif
        @yield('content')
    </div>
</div>
</body>
</html>