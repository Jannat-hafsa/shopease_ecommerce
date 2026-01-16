<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;

class CheckoutController extends Controller
{
    // Show checkout page
    public function index()
    {
        $cart = session('cart', []);
        $total = array_reduce($cart, fn($sum, $item) => $sum + $item['price'] * $item['quantity'], 0);

        if(empty($cart)){
            return redirect()->route('cart')->with('error', 'Your cart is empty!');
        }

        return view('layouts.checkout', compact('cart', 'total'));
    }

    // Place order
    public function placeOrder(Request $request)
    {
        $cart = session('cart', []);

        if(empty($cart)){
            return redirect()->back()->with('error', 'Your cart is empty!');
        }

        $total = array_reduce($cart, fn($sum, $item) => $sum + $item['price'] * $item['quantity'], 0);

        // Create order
        $order = Order::create([
            'user_id' => Auth::id(), // optional, if login required
            'items' => $cart,        // stored as JSON automatically
            'total' => $total,
            'status' => 'pending',
        ]);

        // Clear cart
        session()->forget('cart');

        return redirect()->route('home')->with('success', 'Order placed successfully!');
    }
}
