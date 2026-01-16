<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class SearchController extends Controller
{
    // Search products
    public function index(Request $request)
    {
        $query = $request->input('query');

        $products = Product::where('title', 'LIKE', "%{$query}%")
                           ->orWhere('description', 'LIKE', "%{$query}%")
                           ->get();

        return view('layouts.search', compact('products', 'query'));
    }
}

