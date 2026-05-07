@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold">Order #{{ $order->id }}</h1>
        <a href="{{ route('orders.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded">Back</a>
    </div>

    <div class="grid grid-cols-2 gap-4 mb-6">
        <div class="bg-white p-6 rounded shadow-md">
            <p class="text-gray-600 font-bold">Customer:</p>
            <p class="text-lg">{{ $order->user->name }}</p>
        </div>
        <div class="bg-white p-6 rounded shadow-md">
            <p class="text-gray-600 font-bold">Status:</p>
            <p class="text-lg font-semibold
                {{ $order->status == 'pending' ? 'text-yellow-600' : '' }}
                {{ $order->status == 'shipped' ? 'text-blue-600' : '' }}
                {{ $order->status == 'delivered' ? 'text-green-600' : '' }}
            ">{{ ucfirst($order->status) }}</p>
        </div>
        <div class="bg-white p-6 rounded shadow-md">
            <p class="text-gray-600 font-bold">Total Cost:</p>
            <p class="text-lg font-bold text-green-600">${{ $order->total_cost }}</p>
        </div>
        <div class="bg-white p-6 rounded shadow-md">
            <p class="text-gray-600 font-bold">Order Date:</p>
            <p class="text-lg">{{ $order->order_date->format('M d, Y') }}</p>
        </div>
    </div>

    @if($order->items->count() > 0)
        <div class="bg-white p-6 rounded shadow-md mb-6">
            <h3 class="text-xl font-bold mb-4">Order Items</h3>
            <div class="overflow-x-auto">
                <table class="min-w-full border">
                    <thead class="bg-gray-200">
                        <tr>
                            <th class="px-4 py-2 border">Product</th>
                            <th class="px-4 py-2 border">Quantity</th>
                            <th class="px-4 py-2 border">Price</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($order->items as $item)
                            <tr>
                                <td class="px-4 py-2 border">{{ $item->shoeProduct->name }}</td>
                                <td class="px-4 py-2 border">{{ $item->quantity }}</td>
                                <td class="px-4 py-2 border">${{ $item->price }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    @if($order->payment)
        <div class="bg-white p-6 rounded shadow-md mb-6">
            <h3 class="text-xl font-bold mb-4">Payment Information</h3>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <p class="text-gray-600 font-bold">Payment Status:</p>
                    <p class="text-lg">{{ ucfirst($order->payment->status) }}</p>
                </div>
                <div>
                    <p class="text-gray-600 font-bold">Payment Method:</p>
                    <p class="text-lg">{{ $order->payment->payment_method }}</p>
                </div>
            </div>
        </div>
    @endif

    <div class="flex gap-2">
        <a href="{{ route('orders.edit', $order->id) }}" class="bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2 rounded">Edit</a>
        <form action="{{ route('orders.destroy', $order->id) }}" method="POST" style="display:inline;">
            @csrf
            @method('DELETE')
            <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded">Delete</button>
        </form>
    </div>
</div>
@endsection
