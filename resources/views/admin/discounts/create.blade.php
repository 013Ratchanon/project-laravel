@extends('layouts.admin-one')

@section('title', 'Create Discount')

@section('content')
<div class="card">
    <header class="card-header">
        <p class="card-header-title">
            <span class="icon"><i class="mdi mdi-plus"></i></span>
            Create Discount
        </p>
    </header>
    <div class="card-content">
        <form action="{{ route('admin.discounts.store') }}" method="POST">
            @csrf
            <div class="field">
                <label class="label">Code</label>
                <div class="control">
                    <input class="input" type="text" name="code" required>
                </div>
            </div>
            <div class="field">
                <label class="label">Type</label>
                <div class="control">
                    <div class="select">
                        <select name="type" required>
                            <option value="fixed">Fixed</option>
                            <option value="percentage">Percentage</option>
                        </select>
                    </div>
                </div>
            </div>
            <div class="field">
                <label class="label">Value</label>
                <div class="control">
                    <input class="input" type="number" name="value" step="0.01" required>
                </div>
            </div>
            <div class="field">
                <label class="label">Minimum Amount</label>
                <div class="control">
                    <input class="input" type="number" name="min_amount" step="0.01">
                </div>
            </div>
            <div class="field">
                <label class="label">Maximum Uses</label>
                <div class="control">
                    <input class="input" type="number" name="max_uses">
                </div>
            </div>
            <div class="field">
                <label class="label">Expires At</label>
                <div class="control">
                    <input class="input" type="datetime-local" name="expires_at">
                </div>
            </div>
            <div class="field">
                <div class="control">
                    <button type="submit" class="button blue">Create</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
