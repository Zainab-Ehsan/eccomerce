@extends('layouts.app')
@section('title', 'Order ' . $order->number . ' - Admin')
@section('content')
<div class="ss-wrap">
    <div class="ss-head">
        <div>
            <h1 class="ss-h1">Order {{ $order->number }}</h1>
            <p class="ss-sub" style="margin:0">{{ $order->created_at->format('M j, Y g:i A') }} · {{ $order->user->name }} · {{ $order->payment_method === 'cod' ? 'Cash on delivery' : 'Bank transfer' }}</p>
        </div>
        <a class="ss-btn ss-btn-ghost" href="{{ route('admin.orders.index') }}">← All orders</a>
    </div>

    <div class="ss-grid-3">
        <div>@include('partials.order-details', ['order' => $order])</div>

        <form class="ss-card" action="{{ route('admin.orders.update', $order) }}" method="POST">
            @csrf @method('PUT')
            <h2>Update order</h2>
            <div class="ss-field">
                <label for="status">Status</label>
                <select id="status" name="status">
                    @foreach(\App\Models\Order::STATUSES as $s)<option value="{{ $s }}" @selected($order->status === $s)>{{ ucfirst($s) }}</option>@endforeach
                </select>
                <small>Cancelling returns the items to stock.</small>
            </div>
            <div class="ss-field">
                <label for="payment_status">Payment</label>
                <select id="payment_status" name="payment_status">
                    @foreach(['unpaid', 'paid'] as $s)<option value="{{ $s }}" @selected($order->payment_status === $s)>{{ ucfirst($s) }}</option>@endforeach
                </select>
            </div>
            <button class="ss-btn ss-btn-block" type="submit">Save</button>
        </form>
    </div>
</div>
@endsection
