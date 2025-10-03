@extends('layouts.admin-one')

@section('title', 'Edit Product')

@section('content')
<div class="card">
    <header class="card-header">
        <p class="card-header-title">
            <span class="icon"><i class="mdi mdi-pencil"></i></span>
            Edit Product
        </p>
    </header>
    <div class="card-content">
        <form action="{{ route('admin.products.update', $product) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="field">
                <label class="label">Name</label>
                <div class="control">
                    <input class="input" type="text" name="name" value="{{ $product->name }}" required>
                </div>
            </div>
            <div class="field">
                <label class="label">Description</label>
                <div class="control">
                    <textarea class="textarea" name="description" required>{{ $product->description }}</textarea>
                </div>
            </div>
            <div class="field">
                <label class="label">Price</label>
                <div class="control">
                    <input class="input" type="number" name="price" step="0.01" value="{{ $product->price }}" required>
                </div>
            </div>
            <div class="field">
                <label class="label">Platform</label>
                <div class="control">
                    <input class="input" type="text" name="platform" value="{{ $product->platform }}" required>
                </div>
            </div>
            <div class="field">
                <label class="label">Region</label>
                <div class="control">
                    <input class="input" type="text" name="region" value="{{ $product->region }}" required>
                </div>
            </div>
            <div class="field">
                <label class="label">Stock</label>
                <div class="control">
                    <input class="input" type="number" name="stock" value="{{ $product->stock }}" min="0" required>
                </div>
            </div>
            <div class="field">
                <div class="control">
                    <button type="submit" class="button blue">Update</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
