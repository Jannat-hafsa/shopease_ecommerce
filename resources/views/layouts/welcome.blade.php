@extends('layouts.app')

@section('content')
<div class="container mx-auto px-6 py-10">

    <h2 class="text-3xl font-bold mb-8 text-gray-800">Products</h2>

    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
        @forelse($products as $product)
            <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition">

                {{-- Product Image --}}
                @if($product->image)
                    <img src="{{ asset('uploads/products/'.$product->image) }}"
                         class="w-full h-48 object-cover" alt="{{ $product->title }}">
                @else
                    <div class="w-full h-48 bg-gray-100 flex items-center justify-center text-gray-400">
                        No Image
                    </div>
                @endif

                <div class="p-4">
                    {{-- Product Title --}}
                    <h3 class="font-semibold text-lg text-gray-800 mb-1">{{ $product->title }}</h3>

                    {{-- Category --}}
                    <p class="text-sm text-gray-500 mb-2">Category: {{ $product->category_id }}</p>

                    {{-- Price --}}
                    <div class="flex items-center justify-between">
                        <p class="text-green-600 font-bold text-lg">
                            ৳ {{ $product->price }}
                        </p>
                        @if($product->discount_price)
                            <p class="text-red-600 font-semibold text-sm line-through">
                                ৳ {{ $product->discount_price }}
                            </p>
                        @endif
                    </div>

                    {{-- Add to Cart Button --}}
                  <form action="{{ route('cart.add', $product->id) }}" method="POST">
    @csrf
    <button class="btn bg-green-500 w-full rounded" type="submit">Add to Cart</button>
</form>

                </div>
            </div>
        @empty
            <p class="col-span-full text-center text-gray-500">No products found.</p>
        @endforelse
    </div>

</div>
@endsection
