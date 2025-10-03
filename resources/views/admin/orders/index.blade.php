@extends('layouts.admin-one')

@section('title', 'Orders')

@section('content')
<div class="card has-table">
    <header class="card-header">
        <p class="card-header-title">
            <span class="icon"><i class="mdi mdi-cart-outline"></i></span>
            Orders
        </p>
    </header>
    <div class="card-content">
        <table>
            <thead>
            <tr>
                <th>Order ID</th>
                <th>User</th>
                <th>Total</th>
                <th>Status</th>
                <th>Created At</th>
                <th></th>
            </tr>
            </thead>
            <tbody>
            @foreach ($orders as $order)
                <tr>
                    <td data-label="Order ID">#{{ $order->id }}</td>
                    <td data-label="User">{{ $order->user->name }}</td>
                    <td data-label="Total">${{ $order->total }}</td>
                    <td data-label="Status">
                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $order->status === 'pending' ? 'bg-yellow-100 text-yellow-800' : 'bg-green-100 text-green-800' }}">
                            {{ ucfirst($order->status) }}
                        </span>
                    </td>
                    <td data-label="Created At">{{ $order->created_at->format('M d, Y H:i') }}</td>
                    <td class="actions-cell">
                        <div class="buttons right nowrap">
                            <a href="{{ route('admin.orders.show', $order) }}" class="button small blue">
                                <span class="icon"><i class="mdi mdi-eye"></i></span>
                            </a>
                        </div>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
