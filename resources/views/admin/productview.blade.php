@extends('admin.product')

@section('item')
<div class="container mx-auto p-6">
    <h2 class="text-2xl font-bold mb-6">All Products</h2>


    <table class="min-w-full bg-white border border-gray-300">
        <thead>
            <tr class="bg-gray-100">
                <th class="py-2 px-4 border-b">ID</th>
                <th class="py-2 px-4 border-b">Title</th>
                <th class="py-2 px-4 border-b">Category</th>
                <th class="py-2 px-4 border-b">Price</th>
                <th class="py-2 px-4 border-b">Discount</th>
                <th class="py-2 px-4 border-b">Stock</th>
                <th class="py-2 px-4 border-b">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($products as $product)
            <tr class="text-center">
                <td class="py-2 px-4 border-b">{{ $product->id }}</td>
                <td class="py-2 px-4 border-b">{{ $product->title }}</td>
                <td class="py-2 px-4 border-b">{{ $product->category_name ?? '-' }}</td>
                <td class="py-2 px-4 border-b">৳ {{ $product->price }}</td>
                <td class="py-2 px-4 border-b">
                    {{ $product->discount_price ? '৳ '.$product->discount_price : '-' }}
                </td>
                <td class="py-2 px-4 border-b">{{ $product->stock ?? '-' }}</td>
                <td class="py-2 px-4 border-b">
                    @if($product->status)
                        <span class="text-green-600 font-semibold">Active</span>
                    @else
                        <span class="text-red-600 font-semibold">Inactive</span>
                    @endif
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="text-center py-4">No products found.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

</div>
@endsection

