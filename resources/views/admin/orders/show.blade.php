@extends('layouts.admin-one')

@section('title', 'Order Details #' . $order->id)

@section('content')
<div class="card">
    <header class="card-header">
        <p class="card-header-title">
            <span class="icon"><i class="mdi mdi-cart-outline"></i></span>
            Order Details #{{ $order->id }}
        </p>
    </header>
    <div class="card-content">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <h3 class="text-lg font-medium text-gray-900">Shipping Address</h3>
                <div class="mt-4">
                    <p>{{ $order->first_name }} {{ $order->last_name }}</p>
                    <p>{{ $order->address }}</p>
                    <p>{{ $order->city }}, {{ $order->state }} {{ $order->zip_code }}</p>
                </div>
            </div>
            <div>
                <h3 class="text-lg font-medium text-gray-900">Order Summary</h3>
                <div class="mt-4">
                    <p><span class="font-semibold">Order ID:</span> #{{ $order->id }}</p>
                    <p><span class="font-semibold">Order Date:</span> {{ $order->created_at->format('M d, Y') }}</p>
                    <p><span class="font-semibold">Total:</span> ${{ $order->total }}</p>
                    <p><span class="font-semibold">Status:</span> {{ ucfirst($order->status) }}</p>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card has-table mt-6">
    <header class="card-header">
        <p class="card-header-title">
            <span class="icon"><i class="mdi mdi-format-list-bulleted"></i></span>
            Items Ordered
        </p>
    </header>
    <div class="card-content">
        <table>
            <thead>
            <tr>
                <th>Product</th>
                <th>Price</th>
                <th>Quantity</th>
                <th>Subtotal</th>
            </tr>
            </thead>
            <tbody>
            @foreach ($order->items as $item)
                <tr>
                    <td data-label="Product">{{ $item->product->name }}</td>
                    <td data-label="Price">${{ $item->price }}</td>
                    <td data-label="Quantity">{{ $item->quantity }}</td>
                    <td data-label="Subtotal">${{ $item->price * $item->quantity }}</td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
