<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;

class AdminOrderController extends Controller
{
    public function index()
    {
        // Sob order load
        $orders = Order::orderBy('created_at', 'desc')->get();

        return view('admin.orders', compact('orders'));
    }
}
