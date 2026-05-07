<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Order;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    // List all payments
    public function index()
    {
        $payments = Payment::with('order')->paginate(10);
        return view('payments.index', compact('payments'));
    }

    // Show create form
    public function create()
    {
        $orders = Order::all();
        return view('payments.create', compact('orders'));
    }

    // Store a new payment
    public function store(Request $request)
    {
        $validated = $request->validate([
            'order_id' => 'required|exists:orders,id',
            'amount' => 'required|numeric|min:0',
            'status' => 'required|in:pending,paid,unpaid',
            'payment_method' => 'required|string|max:255',
        ]);

        Payment::create($validated);
        return redirect()->route('payments.index')->with('success', 'Payment created successfully!');
    }

    // Show a specific payment
    public function show($id)
    {
        $payment = Payment::with('order')->findOrFail($id);
        return view('payments.show', compact('payment'));
    }

    // Show edit form
    public function edit($id)
    {
        $payment = Payment::findOrFail($id);
        $orders = Order::all();
        return view('payments.edit', compact('payment', 'orders'));
    }

    // Update a payment
    public function update(Request $request, $id)
    {
        $payment = Payment::findOrFail($id);

        $validated = $request->validate([
            'order_id' => 'required|exists:orders,id',
            'amount' => 'required|numeric|min:0',
            'status' => 'required|in:pending,paid,unpaid',
            'payment_method' => 'required|string|max:255',
        ]);

        $payment->update($validated);
        return redirect()->route('payments.index')->with('success', 'Payment updated successfully!');
    }

    // Delete a payment
    public function destroy($id)
    {
        $payment = Payment::findOrFail($id);
        $payment->delete();
        return redirect()->route('payments.index')->with('success', 'Payment deleted successfully!');
    }
}
