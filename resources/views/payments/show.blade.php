@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold">Payment #{{ $payment->id }}</h1>
        <a href="{{ route('payments.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded">Back</a>
    </div>

    <div class="grid grid-cols-2 gap-4 mb-6">
        <div class="bg-white p-6 rounded shadow-md">
            <p class="text-gray-600 font-bold">Order:</p>
            <p class="text-lg">#{{ $payment->order_id }}</p>
        </div>
        <div class="bg-white p-6 rounded shadow-md">
            <p class="text-gray-600 font-bold">Amount:</p>
            <p class="text-lg font-bold text-green-600">${{ $payment->amount }}</p>
        </div>
        <div class="bg-white p-6 rounded shadow-md">
            <p class="text-gray-600 font-bold">Status:</p>
            <p class="text-lg font-semibold
                {{ $payment->status == 'pending' ? 'text-yellow-600' : '' }}
                {{ $payment->status == 'paid' ? 'text-green-600' : '' }}
                {{ $payment->status == 'unpaid' ? 'text-red-600' : '' }}
            ">{{ ucfirst($payment->status) }}</p>
        </div>
        <div class="bg-white p-6 rounded shadow-md">
            <p class="text-gray-600 font-bold">Method:</p>
            <p class="text-lg">{{ $payment->payment_method }}</p>
        </div>
        <div class="bg-white p-6 rounded shadow-md col-span-2">
            <p class="text-gray-600 font-bold">Transaction Date:</p>
            <p class="text-lg">{{ $payment->transaction_date->format('M d, Y H:i') }}</p>
        </div>
    </div>

    <div class="flex gap-2">
        <a href="{{ route('payments.edit', $payment->id) }}" class="bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2 rounded">Edit</a>
        <form action="{{ route('payments.destroy', $payment->id) }}" method="POST" style="display:inline;">
            @csrf
            @method('DELETE')
            <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded">Delete</button>
        </form>
    </div>
</div>
@endsection
