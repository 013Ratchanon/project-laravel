@extends('layouts.admin-one-guest')

@section('title', 'Register')

@section('content')
    <form method="POST" action="{{ route('register') }}">
        @csrf

        <div class="field">
            <label class="label">Name</label>
            <div class="control">
                <input class="input" type="text" name="name" :value="old('name')" required autofocus>
            </div>
            @error('name')
                <p class="help is-danger">{{ $message }}</p>
            @enderror
        </div>

        <div class="field">
            <label class="label">Email</label>
            <div class="control">
                <input class="input" type="email" name="email" :value="old('email')" required>
            </div>
            @error('email')
                <p class="help is-danger">{{ $message }}</p>
            @enderror
        </div>

        <div class="field">
            <label class="label">Password</label>
            <div class="control">
                <input class="input" type="password" name="password" required>
            </div>
            @error('password')
                <p class="help is-danger">{{ $message }}</p>
            @enderror
        </div>

        <div class="field">
            <label class="label">Confirm Password</label>
            <div class="control">
                <input class="input" type="password" name="password_confirmation" required>
            </div>
            @error('password_confirmation')
                <p class="help is-danger">{{ $message }}</p>
            @enderror
        </div>

        <div class="field grouped">
            <div class="control">
                <button type="submit" class="button blue">
                    Register
                </button>
            </div>
            <div class="control">
                <a href="{{ route('login') }}">
                    Already registered?
                </a>
            </div>
        </div>
    </form>
@endsection
