{{-- One printed 80mm label, in the design chosen in Settings --}}
@if($label['design'] === 'classic')
    @include('orders.partials.receipt', ['order' => $order, 'label' => $label])
@else
    @php($maxItems = 5)
    <div class="label-sheet label-design-{{ $label['design'] }}">
        <div class="label-head">
            <div class="label-brand">
                @if($label['show_logo'])
                    <img src="{{ asset('431219605_1100922654446504_1462438396502192723_n.jpg') }}" alt="">
                @endif
                <span>Transcent Profumo</span>
            </div>
            <div class="label-order">
                <strong>{{ $order->order_number }}</strong>
                <span>{{ $order->created_at->format('M d, Y H:i') }}</span>
            </div>
        </div>

        <div class="label-to">
            @if($label['design'] === 'perfume')
                <svg class="label-bottle" viewBox="0 0 48 64" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round" stroke-linecap="round" aria-hidden="true"><path d="M24 2l6 6-6 7-6-7z"/><path d="M18 8h12"/><path d="M20 15h8v5h-8z"/><path d="M14 20h20l9 10v26l-5 5H10l-5-5V30z"/><path d="M14 20l-2 11v23M34 20l2 11v23M5 30l7 1h24l7-1M12 54h24M12 54l-5 4M36 54l5 4"/><path d="M24 36c1 4 2 5 6 6-4 1-5 2-6 6-1-4-2-5-6-6 4-1 5-2 6-6z" fill="currentColor"/></svg>
            @endif
            <div class="label-name">{{ $order->customer_name }}</div>
            <div class="label-phone">{{ $order->phone }}</div>
            <div class="label-address">{{ $order->address }}</div>
        </div>

        @if($label['design'] !== 'simple')
            <div class="label-items">
                @foreach($order->orderItems->take($maxItems) as $item)
                    <div class="label-item">
                        <span>{{ $item->quantity }} × {{ $item->product_name }}</span>
                        @if($label['show_prices'])
                            <span class="label-price">${{ number_format($item->total_price, 2) }}</span>
                        @endif
                    </div>
                @endforeach
                @if($order->orderItems->count() > $maxItems)
                    <div class="label-item"><strong>+ {{ $order->orderItems->count() - $maxItems }} more</strong></div>
                @endif
            </div>
        @endif

        <div class="label-foot">
            <div class="label-pay">
                <span><b>{{ $order->delivery_type }}</b><i> · </i>{{ $order->payment_type }}</span>
                <strong>{{ $order->payment_status === 'Paid' ? 'PAID' : 'COLLECT $' . number_format($order->total_price, 2) }}</strong>
            </div>
            @if($label['message'])
                <div class="label-message">{{ $label['message'] }}</div>
            @endif
        </div>
    </div>
@endif
