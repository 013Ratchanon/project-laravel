@extends('layouts.admin-one')

@section('title', 'Shopping Cart')

@section('content')
<div class="card has-table">
    <header class="card-header">
        <p class="card-header-title">
            <span class="icon"><i class="mdi mdi-cart"></i></span>
            Shopping Cart
        </p>
    </header>
    <div class="card-content">
        @if (session('success'))
            <div class="notification green">
                <div class="flex flex-col md:flex-row items-center justify-between space-y-3 md:space-y-0">
                    <div>
                        <span class="icon"><i class="mdi mdi-check-circle"></i></span>
                        <b>{{ session('success') }}</b>
                    </div>
                </div>
            </div>
        @endif

        @if ($cartItems->isEmpty())
            <div class="card empty">
                <div class="card-content">
                    <p>Your cart is empty.</p>
                </div>
            </div>
        @else
            <table>
                <thead>
                <tr>
                    <th>Product</th>
                    <th>Price</th>
                    <th>Quantity</th>
                    <th>Total</th>
                    <th></th>
                </tr>
                </thead>
                <tbody>
                @php $total = 0; @endphp
                @foreach ($cartItems as $item)
                    @php $total += $item->product->price * $item->quantity; @endphp
                    <tr>
                        <td data-label="Product">{{ $item->product->name }}</td>
                        <td data-label="Price">${{ $item->product->price }}</td>
                        <td data-label="Quantity">
                            <form action="{{ route('cart.update', $item) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <div class="field addons">
                                    <div class="control">
                                        <input type="number" name="quantity" value="{{ $item->quantity }}" min="1" class="input">
                                    </div>
                                    <div class="control">
                                        <button type="submit" class="button">Update</button>
                                    </div>
                                </div>
                            </form>
                        </td>
                        <td data-label="Total">${{ $item->product->price * $item->quantity }}</td>
                        <td class="actions-cell">
                            <form action="{{ route('cart.destroy', $item) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="button small red">
                                    <span class="icon"><i class="mdi mdi-trash-can"></i></span>
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>

            <div class="mt-6 text-right">
                <p class="text-lg font-semibold">Total: ${{ $total }}</p>
                <a href="{{ route('checkout.create') }}" class="button blue mt-2">Checkout</a>
            </div>
        @endif
    </div>
</div>
@endsection