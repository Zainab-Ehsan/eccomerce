@extends('layouts.app')
@section('title', ($coupon->exists ? 'Edit' : 'New') . ' Coupon - Admin')
@section('content')
<div class="ss-wrap ss-narrow">
    <h1 class="ss-h1">{{ $coupon->exists ? 'Edit coupon' : 'New coupon' }}</h1>
    <p class="ss-sub"><a class="ss-link" href="{{ route('admin.coupons.index') }}">← Back to coupons</a></p>
    <form class="ss-card" method="POST" action="{{ $coupon->exists ? route('admin.coupons.update', $coupon) : route('admin.coupons.store') }}">
        @csrf @if($coupon->exists) @method('PUT') @endif
        <div class="ss-row">
            <div class="ss-field"><label for="code">Code *</label><input id="code" name="code" value="{{ old('code', $coupon->code) }}" style="text-transform:uppercase" required></div>
            <div class="ss-field"><label for="type">Type *</label>
                <select id="type" name="type">
                    <option value="percent" @selected(old('type', $coupon->type) === 'percent')>Percentage (%)</option>
                    <option value="fixed" @selected(old('type', $coupon->type) === 'fixed')>Fixed amount (Rs.)</option>
                </select></div>
        </div>
        <div class="ss-row">
            <div class="ss-field"><label for="value">Value *</label><input id="value" type="number" step="0.01" min="0" name="value" value="{{ old('value', $coupon->value) }}" required></div>
            <div class="ss-field"><label for="min_subtotal">Minimum order (Rs.)</label><input id="min_subtotal" type="number" step="0.01" min="0" name="min_subtotal" value="{{ old('min_subtotal', $coupon->min_subtotal) }}"></div>
        </div>
        <div class="ss-row">
            <div class="ss-field"><label for="usage_limit">Usage limit</label><input id="usage_limit" type="number" min="1" name="usage_limit" value="{{ old('usage_limit', $coupon->usage_limit) }}"><small>Leave empty for unlimited.</small></div>
            <div class="ss-field"><label for="expires_at">Expires</label><input id="expires_at" type="date" name="expires_at" value="{{ old('expires_at', $coupon->expires_at?->format('Y-m-d')) }}"></div>
        </div>
        <label class="ss-check"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $coupon->is_active))> Active</label>
        <button class="ss-btn" type="submit">{{ $coupon->exists ? 'Save changes' : 'Create coupon' }}</button>
    </form>
</div>
@endsection
