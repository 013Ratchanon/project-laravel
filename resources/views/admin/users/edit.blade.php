@extends('layouts.admin-one')

@section('title', 'Edit User')

@section('content')
<div class="card">
    <header class="card-header">
        <p class="card-header-title">
            <span class="icon"><i class="mdi mdi-account-edit"></i></span>
            Edit User
        </p>
    </header>
    <div class="card-content">
        <form action="{{ route('admin.users.update', $user) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="field">
                <label class="label">Name</label>
                <div class="control">
                    <input class="input" type="text" name="name" value="{{ $user->name }}" required>
                </div>
            </div>
            <div class="field">
                <label class="label">Email</label>
                <div class="control">
                    <input class="input" type="email" name="email" value="{{ $user->email }}" required>
                </div>
            </div>
            <div class="field">
                <label class="label">Admin</label>
                <div class="control">
                    <label class="switch">
                        <input type="checkbox" name="is_admin" value="1" {{ $user->is_admin ? 'checked' : '' }}>
                        <span class="check"></span>
                    </label>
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
