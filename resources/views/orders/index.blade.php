@extends('layouts.admin-one')

@section('title', 'My Orders')

@section('content')
<div class="card has-table">
    <header class="card-header">
        <p class="card-header-title">
            <span class="icon"><i class="mdi mdi-cart-outline"></i></span>
            My Orders
        </p>
    </header>
    <div class="card-content">
        <table>
            <thead>
            <tr>
                <th>Order ID</th>
                <th>Date</th>
                <th>Total</th>
                <th>Status</th>
                <th></th>
            </tr>
            </thead>
            <tbody>
            @forelse ($orders as $order)
                <tr>
                    <td data-label="Order ID">#{{ $order->id }}</td>
                    <td data-label="Date">{{ $order->created_at->format('M d, Y') }}</td>
                    <td data-label="Total">${{ $order->total }}</td>
                    <td data-label="Status">
                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $order->status === 'pending' ? 'bg-yellow-100 text-yellow-800' : 'bg-green-100 text-green-800' }}">
                                {{ ucfirst($order->status) }}
                            </span>
                    </td>
                    <td class="actions-cell">
                        <div class="buttons right nowrap">
                            <a href="{{ route('orders.show', $order) }}" class="button small blue">
                                <span class="icon"><i class="mdi mdi-eye"></i></span>
                            </a>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center">You have no orders.</td>
                </tr>
            @endforelse
            </tbody>
        </table>
        <div class="table-pagination">
            {{ $orders->links() }}
        </div>
    </div>
</div>
@endsection