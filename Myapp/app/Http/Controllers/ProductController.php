<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with('category')->latest()->paginate(10);
        return view('products.index', compact('products'));
    }

    public function create()
    {
        $categories = Category::where('status', 1)->get();
        return view('products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'category_id'      => 'required|exists:categories,id',
            'reference'        => 'required|string|max:255|unique:products,reference',
            'name'             => 'required|string|max:255',
            'description'      => 'nullable|string',
            'quantity'         => 'required|integer|min:0',
            'minimum_quantity' => 'required|integer|min:0',
            'color'            => 'nullable|string|max:100',
            'thickness'        => 'nullable|string|max:100',
            'location'         => 'nullable|string|max:255',
            'image'            => 'nullable|image|max:2048',
            'status'           => 'required|in:active,inactive',
        ]);

        $data = $request->only([
            'category_id', 'reference', 'name', 'description',
            'quantity', 'minimum_quantity', 'color', 'thickness',
            'location'
        ]);

        $data['status'] = $request->status === 'active' ? 1 : 0;

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        Product::create($data);

        return redirect()->route('products.index')
            ->with('success', 'Product created successfully.');
    }

    public function edit(Product $product)
    {
        $categories = Category::where('status', 1)->get();
        return view('products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product)
    {
        $request->validate([
            'category_id'      => 'required|exists:categories,id',
            'reference'        => 'required|string|max:255|unique:products,reference,' . $product->id,
            'name'             => 'required|string|max:255',
            'description'      => 'nullable|string',
            'quantity'         => 'required|integer|min:0',
            'minimum_quantity' => 'required|integer|min:0',
            'color'            => 'nullable|string|max:100',
            'thickness'        => 'nullable|string|max:100',
            'location'         => 'nullable|string|max:255',
            'image'            => 'nullable|image|max:2048',
            'status'           => 'required|in:active,inactive',
        ]);

        $data = $request->only([
            'category_id', 'reference', 'name', 'description',
            'quantity', 'minimum_quantity', 'color', 'thickness',
            'location'
        ]);

        $data['status'] = $request->status === 'active' ? 1 : 0;

        if ($request->hasFile('image')) {
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        $product->update($data);

        return redirect()->route('products.index')
            ->with('success', 'Product updated successfully.');
    }

    public function destroy(Product $product)
    {
        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }
        $product->delete();

        return redirect()->route('products.index')
            ->with('success', 'Product deleted successfully.');
    }
}