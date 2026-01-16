@extends('layouts.app')

@section('content')
<div class="bg-white p-6 rounded shadow-md">
    <h2 class="text-2xl font-bold mb-4">Checkout</h2>

    @if(count($cart) > 0)
        <table class="w-full text-left border">
            <thead>
                <tr class="bg-gray-100">
                    <th class="p-2">Product</th>
                    <th class="p-2">Price</th>
                    <th class="p-2">Quantity</th>
                    <th class="p-2">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach($cart as $item)
                <tr class="border-b">
                    <td class="p-2">{{ $item['title'] }}</td>
                    <td class="p-2">৳ {{ $item['price'] }}</td>
                    <td class="p-2">{{ $item['quantity'] }}</td>
                    <td class="p-2">৳ {{ $item['price'] * $item['quantity'] }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div class="mt-4 text-right">
            <h3 class="text-xl font-bold">Total: ৳ {{ $total }}</h3>
        </div>

        <div class="mt-6">
            <form action="{{ route('checkout.placeOrder') }}" method="post">
                @csrf
                <button type="submit"
                        class="bg-green-600 text-white px-6 py-2 rounded hover:bg-green-700 transition">
                    Place Order
                </button>
            </form>
        </div>

    @else
        <p class="text-gray-500">Your cart is empty.</p>
    @endif
</div>
@endsection
