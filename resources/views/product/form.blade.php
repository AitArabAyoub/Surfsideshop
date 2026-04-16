<form action="{{$isCreate ? route('products.store') : route('products.update',$product) }}" method="POST" class="w-[50%] mx-auto" enctype="multipart/form-data">
    @if (!$isCreate)
        @method('PUT')
    @endif   
        @csrf
        <label for="">Name</label>
        <input type="text" name="name" class="" value="{{old('name',$product->name ?? "")}}">
        @error('name')
            <div class="text-red-500">{{ $message }}</div>
        @enderror
        <label for="">Description</label>
        <textarea type="text" name="description" class="">{{old('description',$product->description ?? "")}}</textarea>
        @error('description')
            <div class="text-red-500">{{ $message }}</div>
        @enderror
        <label for="">Price</label>
        <input type="text" name="price" class="" value="{{old('price',$product->price ?? "")}}">
        @error('price')
            <div class="texct-red-500">{{ $message }}</div>
        @enderror
        <label for="">Featured</label>
        <input type="checkbox" name="featured" class="" value="0" {{ old('featured', $product->featured ?? false) ? 'checked' : '' }}>
        @error('featured')
            <div class="text-red-500">{{ $message }}</div>
        @enderror
        <label for="">Image</label>
        @if(isset($product) && $product->image)
            <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="w-20 h-20">
        @endif
        <input type="file" name="image" class="">
        @error('image')
            <div class="text-red-500">{{ $message }}</div>
        @enderror
    <label for="">Category</label>
    <select name="category_id">
        <option value="" disabled selected>Select category</option>
        @foreach ($categories as $category)
            <option value="{{$category->id}}"{{ old('category_id', $product->category_id ?? '') == $category->id ? 'selected' : '' }} >{{$category->name}}</option>
        @endforeach
    </select>
            @error('category_id')
            <div class="text-red-500">{{ $message }}</div>
        @enderror
        <button type="submit" class="bg-blue-500 text-white rounded-md p-2 block mx-auto mt-2">
            {{$isCreate ?  "Create Product" : "Update Product"}}
        </button>

</form>