@extends('layouts.admin-one')

@section('title', 'Discounts')

@section('content')
<div class="card has-table">
    <header class="card-header">
        <p class="card-header-title">
            <span class="icon"><i class="mdi mdi-tag"></i></span>
            Discounts
        </p>
        <a href="{{ route('admin.discounts.create') }}" class="card-header-icon">
            <span class="icon"><i class="mdi mdi-plus"></i></span>
        </a>
    </header>
    <div class="card-content">
        <table>
            <thead>
            <tr>
                <th>Code</th>
                <th>Type</th>
                <th>Value</th>
                <th>Min Amount</th>
                <th>Max Uses</th>
                <th>Uses</th>
                <th>Expires At</th>
                <th></th>
            </tr>
            </thead>
            <tbody>
            @foreach ($discounts as $discount)
                <tr>
                    <td data-label="Code">{{ $discount->code }}</td>
                    <td data-label="Type">{{ ucfirst($discount->type) }}</td>
                    <td data-label="Value">{{ $discount->value }}</td>
                    <td data-label="Min Amount">{{ $discount->min_amount ?? 'N/A' }}</td>
                    <td data-label="Max Uses">{{ $discount->max_uses ?? 'Unlimited' }}</td>
                    <td data-label="Uses">{{ $discount->uses }}</td>
                    <td data-label="Expires At">{{ $discount->expires_at ? $discount->expires_at->format('M d, Y H:i') : 'Never' }}</td>
                    <td class="actions-cell">
                        <div class="buttons right nowrap">
                            <a href="{{ route('admin.discounts.edit', $discount) }}" class="button small blue">
                                <span class="icon"><i class="mdi mdi-pencil"></i></span>
                            </a>
                            <form action="{{ route('admin.discounts.destroy', $discount) }}" method="POST" class="inline-block">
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
