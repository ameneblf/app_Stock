<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductImage;
use App\Models\Category;
use App\Models\Texture;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with(['category', 'texture'])->latest()->get();
        $categories = Category::where('status', 1)->orderBy('name')->get();
        $textures = Texture::where('status', 1)->orderBy('name')->get();

        return view('products.index', compact('products', 'categories', 'textures'));
    }

    public function store(Request $request)
    {
        $request->merge([
            'status' => $request->input('status') ?: 'active',
        ]);

        $this->normalizeDecimalInputs($request, [
            'quantity',
            'minimum_quantity',
            'width',
            'length',
            'thickness',
        ]);

        $request->validate([
            'category_id'      => 'required|exists:categories,id',
            'texture_id'       => 'nullable|exists:textures,id',
            'name'             => 'required|string|max:255',
            'reference'        => 'nullable|string|max:255',
            'description'      => 'nullable|string',
            'quantity'         => 'required|numeric|min:0',
            'minimum_quantity' => 'required|numeric|min:0',
            'width'            => 'nullable|numeric|min:0',
            'length'           => 'nullable|numeric|min:0',
            'thickness'        => 'nullable|numeric|min:0',
            'location'         => 'nullable|string|max:255',
            'image'            => 'nullable|image|max:2048',
            'images'           => 'nullable|array|max:8',
            'images.*'         => 'image|max:4096',
            'status'           => 'required|in:active,inactive',
        ]);

        $data = $request->only([
            'category_id',
            'texture_id',
            'name',
            'reference',
            'description',
            'quantity',
            'minimum_quantity',
            'width',
            'length',
            'thickness',
            'location',
            'image',
            'status'
        ]);

        $data['thickness'] = $request->filled('thickness') ? $request->thickness : 2;
        $data['status']    = $request->status === 'active' ? 1 : 0;

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        $product = Product::create($data);

        $this->storeGalleryImages($request, $product);

        return redirect()->route('products.index')
            ->with('success', __('app.product_created'));
    }

    public function update(Request $request, Product $product)
    {
        $this->normalizeDecimalInputs($request, [
            'quantity',
            'minimum_quantity',
            'width',
            'length',
            'thickness',
        ]);

        $request->validate([
            'category_id'      => 'required|exists:categories,id',
            'texture_id'       => 'nullable|exists:textures,id',
            'name'             => 'required|string|max:255',
            'reference'        => 'nullable|string|max:255',
            'description'      => 'nullable|string',
            'quantity'         => 'required|numeric|min:0',
            'minimum_quantity' => 'required|numeric|min:0',
            'width'            => 'nullable|numeric|min:0',
            'length'           => 'nullable|numeric|min:0',
            'thickness'        => 'nullable|numeric|min:0',
            'location'         => 'nullable|string|max:255',
            'image'            => 'nullable|image|max:2048',
            'images'           => 'nullable|array|max:8',
            'images.*'         => 'image|max:4096',
            'status'           => 'required|in:active,inactive',
        ]);

        $data = $request->only([
            'category_id',
            'texture_id',
            'name',
            'reference',
            'description',
            'quantity',
            'minimum_quantity',
            'width',
            'length',
            'thickness',
            'location',
            'image',
            'status'
        ]);

        $data['thickness'] = $request->filled('thickness') ? $request->thickness : 2;
        $data['status']    = $request->status === 'active' ? 1 : 0;

        if ($request->hasFile('image')) {
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        $product->update($data);
        $this->storeGalleryImages($request, $product);

        return redirect()->route('products.index')
            ->with('success', __('app.product_updated'));
    }

    public function create()
    {
        $categories = Category::where('status', 1)->get();
        $textures = Texture::where('status', 1)->orderBy('name')->get();
        return view('products.create', compact('categories', 'textures'));
    }

    public function show(Product $product)
    {
        $product->load(['category', 'texture', 'images']);
        return view('products.show', compact('product'));
    }



    public function edit(Product $product)
    {
        $categories = Category::where('status', 1)->get();
        $textures = Texture::where('status', 1)->orderBy('name')->get();
        $product->load('images');
        return view('products.edit', compact('product', 'categories', 'textures'));
    }



    public function destroy(Product $product)
    {
        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }

        foreach ($product->images as $image) {
            Storage::disk('public')->delete($image->path);
        }

        $product->delete();

        return redirect()->route('products.index')
            ->with('success', 'Product deleted successfully.');
    }

    public function destroyImage(ProductImage $productImage)
    {
        Storage::disk('public')->delete($productImage->path);
        $productImage->delete();

        return back()->with('success', __('app.product_image_deleted'));
    }

    public function destroyMainImage(Product $product)
    {
        if ($product->image) {
            Storage::disk('public')->delete($product->image);
            $product->update(['image' => null]);
        }

        return back()->with('success', __('app.product_image_deleted'));
    }

    private function normalizeDecimalInputs(Request $request, array $fields): void
    {
        $normalized = [];

        foreach ($fields as $field) {
            if (!$request->has($field) || $request->input($field) === null || $request->input($field) === '') {
                continue;
            }

            $normalized[$field] = $this->normalizeDecimal($request->input($field));
        }

        if ($normalized) {
            $request->merge($normalized);
        }
    }

    private function normalizeDecimal(string|int|float $value): string
    {
        $value = str_replace(' ', '', trim((string) $value));

        if (str_contains($value, ',') && str_contains($value, '.')) {
            $value = str_replace('.', '', $value);
        }

        return str_replace(',', '.', $value);
    }

    private function storeGalleryImages(Request $request, Product $product): void
    {
        if (!$request->hasFile('images')) {
            return;
        }

        foreach ($request->file('images') as $image) {
            $product->images()->create([
                'path' => $image->store('products/gallery', 'public'),
            ]);
        }
    }
}
