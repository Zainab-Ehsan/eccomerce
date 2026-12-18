@if(session('success') || session('error') || $errors->any())
    <div class="ss-flash" role="status">
        @if(session('success'))<div class="ss-alert ss-alert-ok">{{ session('success') }}</div>@endif
        @if(session('error'))<div class="ss-alert ss-alert-err">{{ session('error') }}</div>@endif
        @if($errors->any() && ! request()->routeIs('admin.products.create', 'admin.products.edit', 'login', 'register'))
            <div class="ss-alert ss-alert-err">
                <strong>Please fix the following:</strong>
                <ul>@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
            </div>
        @endif
    </div>
@endif
