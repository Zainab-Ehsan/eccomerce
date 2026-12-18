<div class="ss-card">
    <h2>Items</h2>
    <div class="ss-table-wrap">
    <table class="ss-table">
        <thead><tr><th>Product</th><th class="ss-right">Price</th><th class="ss-right">Qty</th><th class="ss-right">Total</th></tr></thead>
        <tbody>
        @foreach($order->items as $item)
            <tr>
                <td>
                    @if($item->product)<a class="ss-link" href="{{ route('products.show', $item->product) }}">{{ $item->name }}</a>
                    @else {{ $item->name }} @endif
                </td>
                <td class="ss-right">Rs. {{ number_format($item->price, 2) }}</td>
                <td class="ss-right">{{ $item->quantity }}</td>
                <td class="ss-right">Rs. {{ number_format($item->lineTotal(), 2) }}</td>
            </tr>
        @endforeach
        </tbody>
    </table>
    </div>
    <div class="ss-sum" style="max-width:320px;margin-left:auto;margin-top:12px">
        <div><span>Subtotal</span><span>Rs. {{ number_format($order->subtotal, 2) }}</span></div>
        @if($order->discount > 0)<div class="disc"><span>Discount{{ $order->coupon_code ? ' (' . $order->coupon_code . ')' : '' }}</span><span>− Rs. {{ number_format($order->discount, 2) }}</span></div>@endif
        <div><span>Shipping</span><span>{{ $order->shipping > 0 ? 'Rs. ' . number_format($order->shipping, 2) : 'Free' }}</span></div>
        <div class="total"><span>Total</span><span>Rs. {{ number_format($order->total, 2) }}</span></div>
    </div>
</div>

<div class="ss-card">
    <h2>Delivery</h2>
    <p><strong>{{ $order->shipping_name }}</strong></p>
    <p>{{ $order->shipping_address }}, {{ $order->shipping_city }} {{ $order->shipping_postal_code }}</p>
    <p class="ss-sub" style="margin:6px 0 0">{{ $order->shipping_phone }} · {{ $order->shipping_email }}</p>
    @if($order->notes)<p style="margin-top:10px"><em>“{{ $order->notes }}”</em></p>@endif
</div>
