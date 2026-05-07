<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\User;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    // List all orders
    public function index()
    {
        $orders = Order::with('user')->paginate(10);
        return view('orders.index', compact('orders'));
    }

    // Show create form
    public function create()
    {
        $users = User::all();
        return view('orders.create', compact('users'));
    }

    // Store a new order
    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'total_cost' => 'required|numeric|min:0',
            'status' => 'required|in:pending,shipped,delivered',
        ]);

        Order::create($validated);
        return redirect()->route('orders.index')->with('success', 'Order created successfully!');
    }

    // Show a specific order
    public function show($id)
    {
        $order = Order::with('items', 'payment')->findOrFail($id);
        return view('orders.show', compact('order'));
    }

    // Show edit form
    public function edit($id)
    {
        $order = Order::findOrFail($id);
        $users = User::all();
        return view('orders.edit', compact('order', 'users'));
    }

    // Update an order
    public function update(Request $request, $id)
    {
        $order = Order::findOrFail($id);

        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'total_cost' => 'required|numeric|min:0',
            'status' => 'required|in:pending,shipped,delivered',
        ]);

        $order->update($validated);
        return redirect()->route('orders.index')->with('success', 'Order updated successfully!');
    }

    // Delete an order
    public function destroy($id)
    {
        $order = Order::findOrFail($id);
        $order->delete();
        return redirect()->route('orders.index')->with('success', 'Order deleted successfully!');
    }
}
