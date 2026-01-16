<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>ShopEase</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        function toggleCart() {
            const sidebar = document.getElementById('cartSidebar');
            const overlay = document.getElementById('cartOverlay');
            sidebar.classList.toggle('translate-x-full');
            overlay.classList.toggle('hidden');
        }
    </script>
</head>
<body class="bg-gray-100 text-gray-800">

@php
    $cart = session('cart', []);
    $cartCount = array_sum(array_column($cart, 'quantity'));
    $currentCategory = request()->route('category') ?? null; // current active category
@endphp

<header class="bg-white shadow sticky top-0 z-30">
    <nav class="container mx-auto px-6 py-4 flex justify-between items-center">
        <h2 class="text-2xl font-bold text-green-600">ShopEase</h2>

        <div class="flex items-center gap-6">
            <a href="#" class="hover:text-green-600 text-sm font-medium">Become a seller</a>

            <!-- Search Form -->
            <form action="{{ route('products.search') }}" method="GET" class="flex">
                <input type="text" name="query" placeholder="Search products..."
                       class="px-3 py-2 border rounded-l focus:outline-none">
                <button type="submit"
                        class="bg-green-600 text-white px-4 py-2 rounded-r hover:bg-green-700 transition">
                    Search
                </button>
            </form>

            <!-- Cart Button -->
            <button onclick="toggleCart()" class="relative text-2xl focus:outline-none">
                🛒
                <span class="absolute -top-2 -right-2 bg-green-600 text-white text-xs
                             w-5 h-5 flex items-center justify-center rounded-full">
                    {{ $cartCount }}
                </span>
            </button>
        </div>
    </nav>
</header>

<section class="bg-green-600 text-white py-16 text-center">
    <h1 class="text-4xl font-bold mb-4">Best Products, Best Prices</h1>
    <p class="mb-6">Discover quality products with fast delivery</p>
    <a href="{{ route('home') }}" class="bg-white text-green-600 px-6 py-2 rounded hover:bg-gray-200 transition">
        Shop Now
    </a>
</section>
<br>
<!-- Categories Horizontal List -->
<div class="flex gap-4 mb-6 px-6">
    @foreach($categories as $category)
        @php
            $isActive = $currentCategory == $category->category_id;
        @endphp
        <a href="{{ route('category.products', ['category' => $category->category_id]) }}"
           class="relative text-black font-semibold text-xl transition-all
                  hover:scale-110 hover:text-green-700
                  @if($isActive) text-green-700 @endif">

            Category {{ $category->category_id }}

            <!-- Underline -->
            <span class="absolute left-0 -bottom-1 w-full h-0.5 bg-green-500 transition-all
                         @if($isActive) block @else hidden group-hover:block @endif"></span>
        </a>
    @endforeach
</div>

<main class="container mx-auto px-6 py-8">
    @yield('content')
</main>

<footer class="bg-gray-900 text-white py-6 text-center mt-10">
    © {{ date('Y') }} ShopEase. All rights reserved.
</footer>

<!-- Include cart sidebar -->
@include('layouts.cart')

</body>
</html>
