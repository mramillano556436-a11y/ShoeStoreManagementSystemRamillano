<?php

namespace App\Http\Controllers;

use App\Models\ShoeProduct;
use Illuminate\Http\Request;

class ShoeProductController extends Controller
{
    // List all shoe products
    public function index()
    {
        $products = ShoeProduct::paginate(10);
        return view('shoes.index', compact('products'));
    }

    // Show create form
    public function create()
    {
        return view('shoes.create');
    }

    // Store a new shoe product
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'brand' => 'required|string|max:255',
            'category' => 'required|string|max:255',
            'size' => 'required|string',
            'color' => 'required|string',
            'price' => 'required|numeric|min:0',
            'stock_quantity' => 'required|integer|min:0',
            'description' => 'nullable|string',
        ]);

        ShoeProduct::create($validated);
        return redirect()->route('shoes.index')->with('success', 'Shoe product created successfully!');
    }

    // Show a specific shoe product
    public function show($id)
    {
        $product = ShoeProduct::findOrFail($id);
        return view('shoes.show', compact('product'));
    }

    // Show edit form
    public function edit($id)
    {
        $product = ShoeProduct::findOrFail($id);
        return view('shoes.edit', compact('product'));
    }

    // Update a shoe product
    public function update(Request $request, $id)
    {
        $product = ShoeProduct::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'brand' => 'required|string|max:255',
            'category' => 'required|string|max:255',
            'size' => 'required|string',
            'color' => 'required|string',
            'price' => 'required|numeric|min:0',
            'stock_quantity' => 'required|integer|min:0',
            'description' => 'nullable|string',
        ]);

        $product->update($validated);
        return redirect()->route('shoes.index')->with('success', 'Shoe product updated successfully!');
    }

    // Delete a shoe product
    public function destroy($id)
    {
        $product = ShoeProduct::findOrFail($id);
        $product->delete();
        return redirect()->route('shoes.index')->with('success', 'Shoe product deleted successfully!');
    }
}
