<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use App\Models\ProductImage;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with('category', 'primaryImage')->latest()->paginate(15);
        return view('admin.products.index', compact('products'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('admin.products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'price_min'   => 'required|numeric|min:0',
            'price_max'   => 'required|numeric|min:0',
            'description' => 'nullable|string',
            'material'    => 'nullable|string',
            'images.*'    => 'nullable|image|max:2048',
        ]);

        $product = Product::create([
            'category_id'    => $request->category_id,
            'name'           => $request->name,
            'slug'           => Str::slug($request->name) . '-' . time(),
            'description'    => $request->description,
            'material'       => $request->material,
            'recommendation' => $request->recommendation,
            'price_min'      => $request->price_min,
            'price_max'      => $request->price_max,
            'price'          => $request->price_min,
            'stock'          => $request->stock ?? 0,
            'is_bestseller'  => $request->boolean('is_bestseller'),
            'is_active'      => true,
        ]);

        // Upload gambar
        if ($request->hasFile('images')) {
            $currentCount = $product->images()->count();
            foreach ($request->file('images') as $i => $image) {
                if (!$image || !$image->isValid()) continue;
                $path = $image->store('products', 'public');
                ProductImage::create([
                    'product_id' => $product->id,
                    'image'      => $path,
                    'is_primary' => $currentCount === 0 && $i === 0,
                    'order'      => $currentCount + $i,
                ]);
            }
        }
        return redirect()->route('admin.products.index')->with('success', 'Produk berhasil ditambahkan!');
    }

    public function edit(Product $product)
    {
        $categories = Category::all();
        $product->load('images', 'category');
        return view('admin.products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'price_min'   => 'required|numeric|min:0',
            'price_max'   => 'required|numeric|min:0',
            'images.*'    => 'nullable|image|max:2048',
        ]);

        $product->update([
            'category_id'    => $request->category_id,
            'name'           => $request->name,
            'slug'           => Str::slug($request->name) . '-' . $product->id,
            'description'    => $request->description,
            'material'       => $request->material,
            'recommendation' => $request->recommendation,
            'price_min'      => $request->price_min,
            'price_max'      => $request->price_max,
            'price'          => $request->price_min,
            'stock'          => $request->stock ?? 0,
            'is_bestseller'  => $request->boolean('is_bestseller'),
        ]);

    if ($request->hasFile('images')) {
        $currentCount = $product->images()->count();
        foreach ($request->file('images') as $i => $image) {
            $path = $image->store('products', 'public');
            ProductImage::create([
                'product_id' => $product->id,
                'image'      => $path,
                'is_primary' => $currentCount === 0 && $i === 0,
                'order'      => $currentCount + $i,
            ]);
        }
    }

        return redirect()->route('admin.products.index')->with('success', 'Produk berhasil diperbarui!');
    }

    public function destroy(Product $product)
    {
        $product->delete();
        return redirect()->route('admin.products.index')->with('success', 'Produk berhasil dihapus!');
    }

    public function uploadImage(Request $request, Product $product)
    {
        $request->validate(['image' => 'required|image|max:2048']);
        $path = $request->file('image')->store('products', 'public');
        $isPrimary = $product->images()->count() === 0;

        $image = ProductImage::create([
            'product_id' => $product->id,
            'image'      => $path,
            'is_primary' => $isPrimary,
            'order'      => $product->images()->count(),
        ]);

        return response()->json(['success' => true, 'image' => $image]);
    }

    public function deleteImage(Product $product, ProductImage $image)
    {
        Storage::disk('public')->delete($image->image);
        $image->delete();

        // Set foto pertama sebagai primary kalau yang dihapus adalah primary
        if ($image->is_primary) {
            $product->images()->first()?->update(['is_primary' => true]);
        }

        return response()->json(['success' => true]);
    }
}
