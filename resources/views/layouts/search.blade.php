@extends('layouts.app')

@section('content')
    <h2 class="text-2xl font-bold mb-6">
        Search results for: "{{ $query }}"
    </h2>

    @if($products->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-4 gap-6">
            @foreach($products as $product)
                <div class="bg-white p-4 rounded shadow">
                    <h3 class="font-semibold text-lg">{{ $product->title }}</h3>
                    <p class="text-gray-500">৳ {{ $product->price }}</p>
                    <a href="#"
                       class="text-green-600 hover:underline mt-2 inline-block">
                        View Product
                    </a>
                </div>
            @endforeach
        </div>
    @else
        <p class="text-gray-500">No products found.</p>
    @endif
@endsection
