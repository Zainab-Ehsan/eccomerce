@extends('layouts.app')

@section('title', 'Login - ShopSphere')

@section('content')

<div class="container">

    <div style="
        max-width: 450px;
        margin: 30px auto;
        background: white;
        padding: 35px;
        border-radius: 14px;
        border: 1px solid #e5e7eb;
    ">

        <h1 style="margin-bottom: 10px;">
            Welcome Back
        </h1>

        <p style="
            color: #6b7280;
            margin-bottom: 25px;
        ">
            Login to your ShopSphere account.
        </p>

        @if ($errors->any())
            <div style="
                background: #fee2e2;
                color: #991b1b;
                padding: 12px;
                border-radius: 8px;
                margin-bottom: 20px;
            ">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('login.store') }}">
            @csrf

            <div style="margin-bottom: 18px;">
                <label for="email">Email</label>

                <input
                    id="email"
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    required
                    style="
                        width: 100%;
                        padding: 12px;
                        margin-top: 7px;
                        border: 1px solid #d1d5db;
                        border-radius: 7px;
                    "
                >
            </div>

            <div style="margin-bottom: 18px;">
                <label for="password">Password</label>

                <input
                    id="password"
                    type="password"
                    name="password"
                    required
                    style="
                        width: 100%;
                        padding: 12px;
                        margin-top: 7px;
                        border: 1px solid #d1d5db;
                        border-radius: 7px;
                    "
                >
            </div>

            <label style="
                display: flex;
                gap: 8px;
                margin-bottom: 20px;
            ">
                <input type="checkbox" name="remember">
                Remember me
            </label>

            <button type="submit" class="btn">
                Login
            </button>
        </form>

        <p style="margin-top: 20px;">
            Don't have an account?
            <a
                href="{{ route('register') }}"
                style="color: #6366f1; font-weight: 600;"
            >
                Register
            </a>
        </p>

    </div>

</div>

@endsection
