@extends('layouts.app')

@section('title', 'Register - ShopSphere')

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
            Create Account
        </h1>

        <p style="
            color: #6b7280;
            margin-bottom: 25px;
        ">
            Join ShopSphere today.
        </p>

        @if ($errors->any())
            <div style="
                background: #fee2e2;
                color: #991b1b;
                padding: 12px;
                border-radius: 8px;
                margin-bottom: 20px;
            ">
                <ul style="padding-left: 20px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('register.store') }}">
            @csrf

            <div style="margin-bottom: 18px;">
                <label for="name">Name</label>

                <input
                    id="name"
                    type="text"
                    name="name"
                    value="{{ old('name') }}"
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

            <div style="margin-bottom: 22px;">
                <label for="password_confirmation">Confirm Password</label>

                <input
                    id="password_confirmation"
                    type="password"
                    name="password_confirmation"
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

            <button type="submit" class="btn">
                Create Account
            </button>
        </form>

        <p style="margin-top: 20px;">
            Already have an account?
            <a
                href="{{ route('login') }}"
                style="color: #6366f1; font-weight: 600;"
            >
                Login
            </a>
        </p>

    </div>

</div>

@endsection
