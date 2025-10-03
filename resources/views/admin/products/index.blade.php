@extends('layouts.admin-one')

@section('title', 'Products')

@section('content')
<div class="card has-table">
    <header class="card-header">
        <p class="card-header-title">
            <span class="icon"><i class="mdi mdi-gamepad-variant"></i></span>
            Products
        </p>
        <a href="{{ route('admin.products.create') }}" class="card-header-icon">
            <span class="icon"><i class="mdi mdi-plus"></i></span>
        </a>
    </header>
    <div class="card-content">
        <table>
            <thead>
            <tr>
                <th>Name</th>
                <th>Price</th>
                <th>Platform</th>
                <th>Region</th>
                <th>Stock</th>
                <th></th>
            </tr>
            </thead>
            <tbody>
            @foreach ($products as $product)
                <tr>
                    <td data-label="Name">{{ $product->name }}</td>
                    <td data-label="Price">${{ $product->price }}</td>
                    <td data-label="Platform">{{ $product->platform }}</td>
                    <td data-label="Region">{{ $product->region }}</td>
                    <td data-label="Stock">{{ $product->stock }}</td>
                    <td class="actions-cell">
                        <div class="buttons right nowrap">
                            <a href="{{ route('admin.products.edit', $product) }}" class="button small blue">
                                <span class="icon"><i class="mdi mdi-pencil"></i></span>
                            </a>
                            <form action="{{ route('admin.products.destroy', $product) }}" method="POST" class="inline-block">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="button small red">
                                    <span class="icon"><i class="mdi mdi-trash-can"></i></span>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
