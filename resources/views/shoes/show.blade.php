@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold">{{ $product->name }}</h1>
        <a href="{{ route('shoes.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded">Back</a>
    </div>

    <div class="bg-white p-6 rounded shadow-md">
        <div class="grid grid-cols-2 gap-4 mb-4">
            <div>
                <p class="text-gray-600 font-bold">Brand:</p>
                <p class="text-lg">{{ $product->brand }}</p>
            </div>
            <div>
                <p class="text-gray-600 font-bold">Category:</p>
                <p class="text-lg">{{ $product->category }}</p>
            </div>
            <div>
                <p class="text-gray-600 font-bold">Size:</p>
                <p class="text-lg">{{ $product->size }}</p>
            </div>
            <div>
                <p class="text-gray-600 font-bold">Color:</p>
                <p class="text-lg">{{ $product->color }}</p>
            </div>
            <div>
                <p class="text-gray-600 font-bold">Price:</p>
                <p class="text-lg font-bold text-green-600">${{ $product->price }}</p>
            </div>
            <div>
                <p class="text-gray-600 font-bold">Stock Quantity:</p>
                <p class="text-lg">{{ $product->stock_quantity }}</p>
            </div>
        </div>

        @if($product->description)
            <div class="mb-4">
                <p class="text-gray-600 font-bold">Description:</p>
                <p class="text-lg">{{ $product->description }}</p>
            </div>
        @endif

        <div class="flex gap-2">
            <a href="{{ route('shoes.edit', $product->id) }}" class="bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2 rounded">Edit</a>
            <form action="{{ route('shoes.destroy', $product->id) }}" method="POST" style="display:inline;">
                @csrf
                @method('DELETE')
                <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded">Delete</button>
            </form>
        </div>
    </div>
</div>
@endsection
