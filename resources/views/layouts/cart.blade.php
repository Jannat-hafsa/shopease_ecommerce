@php
    $cart = session('cart', []);
@endphp

<div id="cartSidebar"
     class="fixed top-0 right-0 w-80 h-full bg-white shadow-xl z-50 flex flex-col transform translate-x-full transition-transform duration-300">

    <!-- Sidebar Header -->
    <div class="flex justify-between items-center px-6 py-4 border-b">
        <h2 class="text-xl font-bold">Your Cart</h2>
        <button onclick="toggleCart()" class="text-2xl font-bold text-gray-500 hover:text-gray-800">
            &times;
        </button>
    </div>

    <!-- Cart Items -->
    <div class="flex-1 overflow-y-auto p-6">
        @if(count($cart) > 0)
            <ul class="space-y-4">
                @foreach($cart as $item)
                    <li class="flex justify-between border-b pb-3">
                        <div>
                            <h4 class="font-semibold">{{ $item['title'] }}</h4>
                            <p class="text-sm text-gray-500">৳ {{ $item['price'] }}</p>
                            <p class="text-sm">Qty: {{ $item['quantity'] }}</p>
                        </div>

                        <form action="{{ route('cart.remove', $item['id']) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button class="text-red-500 text-xl hover:text-red-700">&times;</button>
                        </form>
                    </li>
                @endforeach
            </ul>

            <!-- Total Price -->
            <div class="mt-4 text-right font-bold text-lg">
                Total: ৳ {{ collect($cart)->sum(fn($i) => $i['price'] * $i['quantity']) }}
            </div>

            <!-- Buy Now -->
            <div class="mt-6">
                <a href="{{ route('checkout') }}"
                   class="block bg-green-600 text-white text-center py-3 rounded-lg font-semibold hover:bg-green-700 transition">
                    Buy Now
                </a>
            </div>

        @else
            <p class="text-gray-500 text-center mt-10">Your cart is empty 🛒</p>
        @endif
    </div>
</div>

<div id="cartOverlay" class="fixed inset-0 bg-black bg-opacity-50 z-40 hidden" onclick="toggleCart()"></div>
