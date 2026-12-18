@extends('layouts.app')
@section('title', 'Customers - Admin')
@section('content')
<div class="ss-wrap">
    <div class="ss-head">
        <div><h1 class="ss-h1">Customers</h1><p class="ss-sub" style="margin:0">{{ $users->total() }} registered users</p></div>
        <a class="ss-btn ss-btn-ghost" href="{{ route('admin.dashboard') }}">← Dashboard</a>
    </div>
    <div class="ss-card ss-table-wrap">
        <table class="ss-table">
            <thead><tr><th>Name</th><th>Email</th><th>Role</th><th>Orders</th><th>Joined</th></tr></thead>
            <tbody>
            @foreach($users as $u)
                <tr><td><strong>{{ $u->name }}</strong></td><td>{{ $u->email }}</td>
                    <td><span class="ss-badge {{ $u->role === 'admin' ? 'ss-b-shipped' : 'ss-b-processing' }}">{{ $u->role }}</span></td>
                    <td>{{ $u->orders_count }}</td><td>{{ $u->created_at->format('M j, Y') }}</td></tr>
            @endforeach
            </tbody>
        </table>
    </div>
    <div style="margin-top:20px">{{ $users->links() }}</div>
</div>
@endsection
