@extends('layouts.admin-one')

@section('title', 'Edit Discount')

@section('content')
<div class="card">
    <header class="card-header">
        <p class="card-header-title">
            <span class="icon"><i class="mdi mdi-pencil"></i></span>
            Edit Discount
        </p>
    </header>
    <div class="card-content">
        <form action="{{ route('admin.discounts.update', $discount) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="field">
                <label class="label">Code</label>
                <div class="control">
                    <input class="input" type="text" name="code" value="{{ $discount->code }}" required>
                </div>
            </div>
            <div class="field">
                <label class="label">Type</label>
                <div class="control">
                    <div class="select">
                        <select name="type" required>
                            <option value="fixed" {{ $discount->type == 'fixed' ? 'selected' : '' }}>Fixed</option>
                            <option value="percentage" {{ $discount->type == 'percentage' ? 'selected' : '' }}>Percentage</option>
                        </select>
                    </div>
                </div>
            </div>
            <div class="field">
                <label class="label">Value</label>
                <div class="control">
                    <input class="input" type="number" name="value" step="0.01" value="{{ $discount->value }}" required>
                </div>
            </div>
            <div class="field">
                <label class="label">Minimum Amount</label>
                <div class="control">
                    <input class="input" type="number" name="min_amount" step="0.01" value="{{ $discount->min_amount }}">
                </div>
            </div>
            <div class="field">
                <label class="label">Maximum Uses</label>
                <div class="control">
                    <input class="input" type="number" name="max_uses" value="{{ $discount->max_uses }}">
                </div>
            </div>
            <div class="field">
                <label class="label">Expires At</label>
                <div class="control">
                    <input class="input" type="datetime-local" name="expires_at" value="{{ $discount->expires_at ? $discount->expires_at->format('Y-m-d	H:i') : '' }}">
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
