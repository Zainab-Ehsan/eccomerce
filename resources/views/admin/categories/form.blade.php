@extends('layouts.app')
@section('title', ($category->exists ? 'Edit' : 'New') . ' Category - Admin')
@section('content')
<div class="ss-wrap ss-narrow">
    <h1 class="ss-h1">{{ $category->exists ? 'Edit category' : 'New category' }}</h1>
    <p class="ss-sub"><a class="ss-link" href="{{ route('admin.categories.index') }}">← Back to categories</a></p>
    <form class="ss-card" method="POST" action="{{ $category->exists ? route('admin.categories.update', $category) : route('admin.categories.store') }}">
        @csrf @if($category->exists) @method('PUT') @endif
        <div class="ss-field"><label for="name">Name *</label><input id="name" name="name" value="{{ old('name', $category->name) }}" required></div>
        <div class="ss-field"><label for="description">Description</label><textarea id="description" name="description">{{ old('description', $category->description) }}</textarea></div>
        <button class="ss-btn" type="submit">{{ $category->exists ? 'Save changes' : 'Create category' }}</button>
    </form>
</div>
@endsection
