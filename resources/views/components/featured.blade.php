<div class="py-5">
    <div>
        <h2 class="text-center text-5xl font-bold tracking-wide">Featured Products</h2>
        <p class="text-gray-500 text-center text-xl">Summer Collection New Modern Design</p>
    </div>
    <div class="grid grid-cols-4 gap-5 container pt-5">
        @foreach ($fproducts as $item)
            @include('components.product')
        @endforeach
    </div>
</div>