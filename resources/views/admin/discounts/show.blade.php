@extends('layouts.admin-one')

@section('title', 'Discount Details #' . $discount->id)

@section('content')
<div class="card">
    <header class="card-header">
        <p class="card-header-title">
            <span class="icon"><i class="mdi mdi-tag"></i></span>
            Discount Details #{{ $discount->id }}
        </p>
    </header>
    <div class="card-content">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <h3 class="text-lg font-medium text-gray-900">Discount Information</h3>
                <div class="mt-4">
                    <p><span class="font-semibold">Code:</span> {{ $discount->code }}</p>
                    <p><span class="font-semibold">Type:</span> {{ ucfirst($discount->type) }}</p>
                    <p><span class="font-semibold">Value:</span> {{ $discount->value }}</p>
                    <p><span class="font-semibold">Minimum Amount:</span> {{ $discount->min_amount ?? 'N/A' }}</p>
                    <p><span class="font-semibold">Maximum Uses:</span> {{ $discount->max_uses ?? 'Unlimited' }}</p>
                    <p><span class="font-semibold">Uses:</span> {{ $discount->uses }}</p>
                    <p><span class="font-semibold">Expires At:</span> {{ $discount->expires_at ? $discount->expires_at->format('M d, Y H:i') : 'Never' }}</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
