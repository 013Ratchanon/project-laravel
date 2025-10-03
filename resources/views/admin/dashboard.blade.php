@extends('layouts.admin-one')

@section('title', 'Admin Dashboard')

@section('content')
<div class="grid grid-cols-1 gap-6 lg:grid-cols-3 mb-6">
    <div class="card">
        <div class="card-content">
            <div class="flex items-center justify-between">
                <div class="widget-label">
                    <h3>
                        Products
                    </h3>
                    <h1>
                        {{ $productCount }}
                    </h1>
                </div>
                <span class="icon widget-icon text-green-500"><i class="mdi mdi-gamepad-variant mdi-48px"></i></span>
            </div>
        </div>
    </div>
    <div class="card">
        <div class="card-content">
            <div class="flex items-center justify-between">
                <div class="widget-label">
                    <h3>
                        Orders
                    </h3>
                    <h1>
                        {{ $orderCount }}
                    </h1>
                </div>
                <span class="icon widget-icon text-blue-500"><i class="mdi mdi-cart-outline mdi-48px"></i></span>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-content">
            <div class="flex items-center justify-between">
                <div class="widget-label">
                    <h3>
                        Users
                    </h3>
                    <h1>
                        {{ $userCount }}
                    </h1>
                </div>
                <span class="icon widget-icon text-red-500"><i class="mdi mdi-account-multiple mdi-48px"></i></span>
            </div>
        </div>
    </div>
</div>
@endsection
