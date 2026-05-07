@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold">Orders</h1>
        <a href="{{ route('orders.create') }}" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded">Create Order</a>
    </div>

    @if ($message = Session::get('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
            {{ $message }}
        </div>
    @endif

    <div class="overflow-x-auto">
        <table class="min-w-full bg-white border border-gray-300">
            <thead class="bg-gray-200">
                <tr>
                    <th class="px-4 py-2 border">Order ID</th>
                    <th class="px-4 py-2 border">Customer</th>
                    <th class="px-4 py-2 border">Total Cost</th>
                    <th class="px-4 py-2 border">Status</th>
                    <th class="px-4 py-2 border">Date</th>
                    <th class="px-4 py-2 border">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($orders as $order)
                    <tr class="hover:bg-gray-100">
                        <td class="px-4 py-2 border">#{{ $order->id }}</td>
                        <td class="px-4 py-2 border">{{ $order->user->name }}</td>
                        <td class="px-4 py-2 border">${{ $order->total_cost }}</td>
                        <td class="px-4 py-2 border">
                            <span class="px-2 py-1 rounded text-sm font-semibold
                                {{ $order->status == 'pending' ? 'bg-yellow-200 text-yellow-800' : '' }}
                                {{ $order->status == 'shipped' ? 'bg-blue-200 text-blue-800' : '' }}
                                {{ $order->status == 'delivered' ? 'bg-green-200 text-green-800' : '' }}
                            ">{{ ucfirst($order->status) }}</span>
                        </td>
                        <td class="px-4 py-2 border">{{ $order->order_date->format('M d, Y') }}</td>
                        <td class="px-4 py-2 border">
                            <a href="{{ route('orders.show', $order->id) }}" class="text-blue-500 hover:underline">View</a> |
                            <a href="{{ route('orders.edit', $order->id) }}" class="text-yellow-500 hover:underline">Edit</a> |
                            <form action="{{ route('orders.destroy', $order->id) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-500 hover:underline">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-2 border text-center">No orders found</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $orders->links() }}
    </div>
</div>
@endsection
