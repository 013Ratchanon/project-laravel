@extends('layouts.admin-one')

@section('title', 'Checkout')

@section('content')
<div class="card">
    <header class="card-header">
        <p class="card-header-title">
            <span class="icon"><i class="mdi mdi-credit-card-outline"></i></span>
            Checkout
        </p>
    </header>
    <div class="card-content">
        <form action="{{ route('checkout.store') }}" method="POST">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <h3 class="text-lg font-medium text-gray-900">Shipping Address</h3>
                    <div class="field">
                        <label class="label">First Name</label>
                        <div class="control">
                            <input type="text" name="first_name" class="input" required>
                        </div>
                    </div>
                    <div class="field">
                        <label class="label">Last Name</label>
                        <div class="control">
                            <input type="text" name="last_name" class="input" required>
                        </div>
                    </div>
                    <div class="field">
                        <label class="label">Address</label>
                        <div class="control">
                            <input type="text" name="address" class="input" required>
                        </div>
                    </div>
                    <div class="field">
                        <label class="label">City</label>
                        <div class="control">
                            <input type="text" name="city" class="input" required>
                        </div>
                    </div>
                    <div class="field">
                        <label class="label">State</label>
                        <div class="control">
                            <input type="text" name="state" class="input" required>
                        </div>
                    </div>
                    <div class="field">
                        <label class="label">Zip Code</label>
                        <div class="control">
                            <input type="text" name="zip_code" class="input" required>
                        </div>
                    </div>
                </div>
                <div>
                    <h3 class="text-lg font-medium text-gray-900">Order Summary</h3>
                    <div class="mt-4 space-y-4">
                        @php $total = 0; @endphp
                        @foreach ($cartItems as $item)
                            @php $total += $item->product->price * $item->quantity; @endphp
                            <div class="flex justify-between">
                                <div>
                                    <p class="font-medium">{{ $item->product->name }}</p>
                                    <p class="text-sm text-gray-500">Quantity: {{ $item->quantity }}</p>
                                </div>
                                <p class="text-gray-700">${{ $item->product->price * $item->quantity }}</p>
                            </div>
                        @endforeach
                    </div>
                    <div class="mt-6 pt-6 border-t border-gray-200 flex justify-between font-bold">
                        <p>Total</p>
                        <p>${{ $total }}</p>
                    </div>
                    <div class="mt-6">
                        <button type="submit" class="button blue w-full">Place Order</button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection