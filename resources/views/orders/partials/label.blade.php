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
            <div class="label-name">{{ $order->customer_name }}</div>
            <div class="label-phone">{{ $order->phone }}</div>
            <div class="label-address">{{ $order->address }}</div>
        </div>

        @if($label['design'] === 'address')
            <div class="label-items">
                @foreach($order->orderItems->take($maxItems) as $item)
                    <div class="label-item">
                        <span>{{ $item->quantity }} × {{ $item->product_name }}</span>
                        @if($label['show_prices'])
                            <span>${{ number_format($item->total_price, 2) }}</span>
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
                <span>{{ $order->delivery_type }} · {{ $order->payment_type }}</span>
                <strong>{{ $order->payment_status === 'Paid' ? 'PAID' : 'COLLECT $' . number_format($order->total_price, 2) }}</strong>
            </div>
            @if($label['message'])
                <div class="label-message">{{ $label['message'] }}</div>
            @endif
        </div>
    </div>
@endif
