@extends('layouts.app')
@section('title', 'Categories - Admin')
@section('content')
<div class="ss-wrap">
    <div class="ss-head">
        <div><h1 class="ss-h1">Categories</h1><p class="ss-sub" style="margin:0">Organise your catalog.</p></div>
        <div class="ss-actions"><a class="ss-btn ss-btn-ghost" href="{{ route('admin.dashboard') }}">← Dashboard</a>
            <a class="ss-btn" href="{{ route('admin.categories.create') }}">+ Add category</a></div>
    </div>
    <div class="ss-card ss-table-wrap">
        <table class="ss-table">
            <thead><tr><th>Name</th><th>Slug</th><th>Products</th><th></th></tr></thead>
            <tbody>
            @foreach($categories as $c)
                <tr>
                    <td><strong>{{ $c->name }}</strong><br><small class="ss-sub">{{ Str::limit($c->description, 70) }}</small></td>
                    <td>{{ $c->slug }}</td><td>{{ $c->products_count }}</td>
                    <td class="ss-right"><div class="ss-actions" style="justify-content:flex-end">
                        <a class="ss-btn ss-btn-ghost ss-btn-sm" href="{{ route('admin.categories.edit', $c) }}">Edit</a>
                        <form action="{{ route('admin.categories.destroy', $c) }}" method="POST" onsubmit="return confirm('Delete this category?')">@csrf @method('DELETE')
                            <button class="ss-btn ss-btn-danger ss-btn-sm" type="submit">Delete</button></form>
                    </div></td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
    <div style="margin-top:20px">{{ $categories->links() }}</div>
</div>
@endsection
