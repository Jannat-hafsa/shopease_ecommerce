@extends('admin.dashboard')

@section('pages')
<h1 class="text-2xl font-bold ml-10 mb-4">All Orders</h1>

<table class="w-11/12 mx-auto border">
    <thead>
        <tr class="bg-gray-200">
            <th class="px-4 py-2">Order ID</th>
            <th class="px-4 py-2">User ID</th>
            <th class="px-4 py-2">Products</th>
            <th class="px-4 py-2">Total</th>
            <th class="px-4 py-2">Status</th>
            <th class="px-4 py-2">Date</th>
        </tr>
    </thead>
    <tbody>
        @foreach($orders as $order)
            <tr class="border-t">
                <td class="px-4 py-2">{{ $order->id }}</td>
                <td class="px-4 py-2">{{ $order->user_id ?? 'Guest' }}</td>
                <td class="px-4 py-2">
                    <ul>
                        @php
                            $items = $order->items ?? [];
                        @endphp
                        @foreach($items as $item)
                            <li>{{ $item['title'] ?? 'Product deleted' }} x {{ $item['quantity'] }}</li>
                        @endforeach
                    </ul>
                </td>
                <td class="px-4 py-2">${{ $order->total }}</td>
              <td class="px-4 py-2">
    <button class="px-3 py-1 rounded
        {{ $order->status ? 'bg-green-300 text-green-900' : 'bg-red-300 text-red-900' }}">
        {{ $order->status ? 'Completed' : 'Pending' }}
    </button>
</td>

                <td class="px-4 py-2">{{ $order->created_at->format('d-m-Y H:i') }}</td>
            </tr>
        @endforeach
    </tbody>
</table>
@endsection
