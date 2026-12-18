@extends('layouts.app')
@section('title', 'Coupons - Admin')
@section('content')
<div class="ss-wrap">
    <div class="ss-head">
        <div><h1 class="ss-h1">Coupons</h1><p class="ss-sub" style="margin:0">Discount codes for customers.</p></div>
        <div class="ss-actions"><a class="ss-btn ss-btn-ghost" href="{{ route('admin.dashboard') }}">← Dashboard</a>
            <a class="ss-btn" href="{{ route('admin.coupons.create') }}">+ Add coupon</a></div>
    </div>
    <div class="ss-card ss-table-wrap">
        <table class="ss-table">
            <thead><tr><th>Code</th><th>Discount</th><th>Min. order</th><th>Used</th><th>Expires</th><th>Status</th><th></th></tr></thead>
            <tbody>
            @forelse($coupons as $c)
                <tr>
                    <td><strong>{{ $c->code }}</strong></td>
                    <td>{{ $c->type === 'percent' ? rtrim(rtrim(number_format($c->value, 2), '0'), '.') . '%' : 'Rs. ' . number_format($c->value) }}</td>
                    <td>Rs. {{ number_format($c->min_subtotal) }}</td>
                    <td>{{ $c->used_count }}{{ $c->usage_limit ? ' / ' . $c->usage_limit : '' }}</td>
                    <td>{{ $c->expires_at?->format('M j, Y') ?? '—' }}</td>
                    <td><span class="ss-badge {{ $c->is_active ? 'ss-b-active' : 'ss-b-inactive' }}">{{ $c->is_active ? 'Active' : 'Inactive' }}</span></td>
                    <td class="ss-right"><div class="ss-actions" style="justify-content:flex-end">
                        <a class="ss-btn ss-btn-ghost ss-btn-sm" href="{{ route('admin.coupons.edit', $c) }}">Edit</a>
                        <form action="{{ route('admin.coupons.destroy', $c) }}" method="POST" onsubmit="return confirm('Delete this coupon?')">@csrf @method('DELETE')
                            <button class="ss-btn ss-btn-danger ss-btn-sm" type="submit">Delete</button></form>
                    </div></td>
                </tr>
            @empty
                <tr><td colspan="7" class="ss-empty">No coupons yet.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div style="margin-top:20px">{{ $coupons->links() }}</div>
</div>
@endsection
