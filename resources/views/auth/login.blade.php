@extends('layouts.admin-one-guest')

@section('title', 'Login')

@section('content')
    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="field">
            <label class="label">Email</label>
            <div class="control">
                <input class="input" type="email" name="email" :value="old('email')" required autofocus>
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
            <div class="control">
                <label class="checkbox">
                    <input type="checkbox" name="remember">
                    <span class="check"></span>
                    <span class="control-label">Remember me</span>
                </label>
            </div>
        </div>

        <div class="field grouped">
            <div class="control">
                <button type="submit" class="button blue">
                    Log in
                </button>
            </div>
            @if (Route::has('password.request'))
                <div class="control">
                    <a href="{{ route('password.request') }}">
                        Forgot your password?
                    </a>
                </div>
            @endif
        </div>
    </form>
@endsection
