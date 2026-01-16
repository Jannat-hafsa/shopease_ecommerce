<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    /* =======================
       ADMIN: Add Product Page
    ======================== */
    public function create()
    {
        return view('admin.addProduct');
    }

    /* =======================
       ADMIN: Store Product
    ======================== */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'price' => 'required|numeric',
            'discount_price' => 'nullable|numeric',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'stock' => 'nullable|integer',
            'category_id' => 'required|string',
            'status' => 'required|boolean',
        ]);

        // Image upload
        if ($request->hasFile('image')) {
            $imageName = time() . '_' . $request->image->getClientOriginalName();
            $request->image->move(public_path('uploads/products'), $imageName);
        } else {
            $imageName = null;
        }

        // Unique slug
        $slug = Str::slug($request->title);
        $originalSlug = $slug;
        $count = 1;
        while (Product::where('slug', $slug)->exists()) {
            $slug = $originalSlug . '-' . $count;
            $count++;
        }

        Product::create([
            'title' => $request->title,
            'slug' => $slug,
            'description' => $request->description,
            'price' => $request->price,
            'discount_price' => $request->discount_price,
            'image' => $imageName,
            'stock' => $request->stock,
            'category_id' => $request->category_id,
            'status' => $request->status,
        ]);

        return redirect()->back()->with('success', 'Product added successfully!');
    }

    /* =======================
       USER: All Products Page
    ======================== */
    public function index()
    {
        $products = Product::where('status', 1)->get();

        // 🔥 product table theke unique categories
        $categories = Product::select('category_id')
            ->distinct()
            ->get();

        return view('layouts.welcome', compact('products', 'categories'));
    }

    /* =======================
       USER: Category Wise Product
    ======================== */
    public function categoryWise($category)
    {
        $products = Product::where('category_id', $category)
            ->where('status', 1)
            ->get();

        $categories = Product::select('category_id')
            ->distinct()
            ->get();

        return view('layouts.welcome', compact('products', 'categories'));
    }

    /* =======================
       ADMIN: All Products View
    ======================== */
    public function adminProducts()
    {
        $products = Product::all();
        return view('admin.productview', compact('products'));
    }

    /* =======================
       ADMIN: Cart Products (optional)
    ======================== */
    public function cartProducts()
    {
        $products = Product::all();
        return view('admin.productview', compact('products'));
    }
}
