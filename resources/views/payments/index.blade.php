@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold">Payments</h1>
        <a href="{{ route('payments.create') }}" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded">Create Payment</a>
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
                    <th class="px-4 py-2 border">Amount</th>
                    <th class="px-4 py-2 border">Status</th>
                    <th class="px-4 py-2 border">Method</th>
                    <th class="px-4 py-2 border">Date</th>
                    <th class="px-4 py-2 border">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($payments as $payment)
                    <tr class="hover:bg-gray-100">
                        <td class="px-4 py-2 border">#{{ $payment->order_id }}</td>
                        <td class="px-4 py-2 border">${{ $payment->amount }}</td>
                        <td class="px-4 py-2 border">
                            <span class="px-2 py-1 rounded text-sm font-semibold
                                {{ $payment->status == 'pending' ? 'bg-yellow-200 text-yellow-800' : '' }}
                                {{ $payment->status == 'paid' ? 'bg-green-200 text-green-800' : '' }}
                                {{ $payment->status == 'unpaid' ? 'bg-red-200 text-red-800' : '' }}
                            ">{{ ucfirst($payment->status) }}</span>
                        </td>
                        <td class="px-4 py-2 border">{{ $payment->payment_method }}</td>
                        <td class="px-4 py-2 border">{{ $payment->transaction_date->format('M d, Y') }}</td>
                        <td class="px-4 py-2 border">
                            <a href="{{ route('payments.show', $payment->id) }}" class="text-blue-500 hover:underline">View</a> |
                            <a href="{{ route('payments.edit', $payment->id) }}" class="text-yellow-500 hover:underline">Edit</a> |
                            <form action="{{ route('payments.destroy', $payment->id) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-500 hover:underline">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-2 border text-center">No payments found</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $payments->links() }}
    </div>
</div>
@endsection
