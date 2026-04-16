<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title')</title>
    @vite(['resources/css/app.css','resources/js/app.js'])
</head>
<body>
    <header class="bg-[#e3e6f3]">
        <div class="container flex justify-between items-center gap-5 py-5">
            <a href="">
                <img src="{{ asset('images/logo.png') }}" alt="Logo">
            </a>
            <nav class="flex-1 flex gap-5 justify-center">
                <a href="{{route('home')}}" class="text-md font-semibold">Home</a>
                <a href="{{route('shop.index')}}" class="text-md font-semibold">Shop</a>
                <a href="{{route('cart')}}" class="text-md font-semibold">Cart</a>
            </nav>
            <div class="flex justify-center items-center gap-5">
                @guest
                    <a href="{{route('register')}}">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                        </svg>
                    </a>
                @else
                @can('viewAdmin', auth()->user())
                    <a href="{{route('dashboard')}}">Dashboard</a>                
                @endcan
                    <a href="{{route('logout')}}" >Logout</a>
                    <span>Hello {{Auth::user()->name}}</span>
                @endguest
                <a href="{{route('cart')}}" class="relative">            
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 1 0-7.5 0v4.5m11.356-1.993 1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 0 1-1.12-1.243l1.264-12A1.125 1.125 0 0 1 5.513 7.5h12.974c.576 0 1.059.435 1.119 1.007ZM8.625 10.5a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm7.5 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z" />
                    </svg>
                    <span class="badge-blue absolute -top-3 -right-3 w-6 h-6 rounded-full flex justify-center items-center">{{count(session()->get('cart') ?? [])}}</span>
                </a>
            </div>
        </div>
    </header>
    <main class="">
                @if(session('success'))
            <div class="bg-green-200 p-2 rounded-md fixed bottom-10 right-10">
                {{session('success')}}
            </div>
        @endif
        @yield('content')
    </main>
</body>
</html>