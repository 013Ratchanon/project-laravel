@extends('layouts.admin-one')

@section('title', $product->name)

@section('content')
<div class="card">
    <div class="card-content">
        <div class="flex flex-col">
            <p class="text-lg font-semibold">{{ $product->name }}</p>
            <p class="text-gray-600">{{ $product->description }}</p>
            <p class="text-gray-800 font-bold mt-4">${{ $product->price }}</p>
            <p class="text-sm text-gray-500">Platform: {{ $product->platform }}</p>
            <p class="text-sm text-gray-500">Region: {{ $product->region }}</p>
            <p class="text-sm text-gray-500">Stock: {{ $product->stock }}</p>

            <div class="mt-6">
                <form action="{{ route('cart.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                    <div class="field addons">
                        <div class="control">
                            <label for="quantity" class="label">Quantity:</label>
                        </div>
                        <div class="control">
                            <input type="number" id="quantity" name="quantity" value="1" min="1" class="input">
                        </div>
                    </div>
                    <button type="submit" class="button blue mt-4">Add to Cart</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection