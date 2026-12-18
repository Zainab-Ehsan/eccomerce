@extends('layouts.app')
@section('title', 'My Profile - ShopSphere')
@section('content')
<div class="ss-wrap ss-narrow">
    <h1 class="ss-h1">My Profile</h1>
    <p class="ss-sub">Update your account details and password.</p>

    <form class="ss-card" action="{{ route('profile.update') }}" method="POST">
        @csrf @method('PUT')
        <h2>Account</h2>
        <div class="ss-field"><label for="name">Name</label><input id="name" name="name" value="{{ old('name', $user->name) }}" required></div>
        <div class="ss-field"><label for="email">Email</label><input id="email" type="email" name="email" value="{{ old('email', $user->email) }}" required></div>
        <button class="ss-btn" type="submit">Save changes</button>
    </form>

    <form class="ss-card" action="{{ route('profile.password') }}" method="POST">
        @csrf @method('PUT')
        <h2>Change password</h2>
        <div class="ss-field"><label for="current_password">Current password</label><input id="current_password" type="password" name="current_password" autocomplete="current-password" required></div>
        <div class="ss-row">
            <div class="ss-field"><label for="password">New password</label><input id="password" type="password" name="password" autocomplete="new-password" required></div>
            <div class="ss-field"><label for="password_confirmation">Confirm new password</label><input id="password_confirmation" type="password" name="password_confirmation" autocomplete="new-password" required></div>
        </div>
        <button class="ss-btn" type="submit">Update password</button>
    </form>
</div>
@endsection
