@extends('layouts.admin-one')

@section('title', 'Create Product')

@section('content')
<div class="card">
    <header class="card-header">
        <p class="card-header-title">
            <span class="icon"><i class="mdi mdi-plus"></i></span>
            Create Product
        </p>
    </header>
    <div class="card-content">
        <form action="{{ route('admin.products.store') }}" method="POST">
            @csrf
            <div class="field">
                <label class="label">Name</label>
                <div class="control">
                    <input class="input" type="text" name="name" required>
                </div>
            </div>
            <div class="field">
                <label class="label">Description</label>
                <div class="control">
                    <textarea class="textarea" name="description" required></textarea>
                </div>
            </div>
            <div class="field">
                <label class="label">Price</label>
                <div class="control">
                    <input class="input" type="number" name="price" step="0.01" required>
                </div>
            </div>
            <div class="field">
                <label class="label">Platform</label>
                <div class="control">
                    <input class="input" type="text" name="platform" required>
                </div>
            </div>
            <div class="field">
                <label class="label">Region</label>
                <div class="control">
                    <input class="input" type="text" name="region" required>
                </div>
            </div>
            <div class="field">
                <label class="label">Stock</label>
                <div class="control">
                    <input class="input" type="number" name="stock" min="0" required>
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
