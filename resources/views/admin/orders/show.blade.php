@extends('layouts.admin')
@section('title', __('ui.order').' '.$order->order_number)
@section('content')
    <div class="box">
        <span class="badge badge-{{ $order->status }}">{{ $order->statusLabel() }}</span>
        @include('components.steps')
    </div>
    <div class="two">
        <div>
            <div class="box">
                <h2>{{ __('ui.customer') }}</h2>
                <table>
                    @foreach([
                        'first_name' => $order->first_name ?: $order->customer_name, 'last_name' => $order->last_name,
                        'phone' => $order->customer_phone, 'phone2' => $order->phone2, 'checkout.email' => $order->customer_email,
                        'checkout.governorate' => $order->governorate?->name(), 'checkout.city' => $order->city,
                        'postal_code' => $order->postal_code, 'location' => $order->address, 'notes' => $order->notes,
                        'payment' => __('messages.cod'), 'placed_at' => $order->created_at->format('d/m/Y H:i'),
                    ] as $k => $v)
                        @if($v)<tr><th>{{ __(str_contains($k, '.') ? $k : "ui.$k") }}</th><td>{{ $v }}</td></tr>@endif
                    @endforeach
                </table>
            </div>
            <div class="box">
                <h2>{{ __('ui.history') }}</h2>
                <table>
                    @foreach(['pending' => $order->created_at, 'confirmed' => $order->confirmed_at, 'shipped' => $order->shipped_at, 'delivered' => $order->delivered_at, 'cancelled' => $order->cancelled_at] as $s => $at)
                        @if($at)<tr><th>{{ __("ui.status_$s") }}</th><td>{{ $at->format('d/m/Y H:i') }}</td></tr>@endif
                    @endforeach
                </table>
            </div>
        </div>
        <div>
            <div class="box">
                <table>
                    <tr><th>{{ __('ui.product') }}</th><th>{{ __('ui.sku') }}</th><th>{{ __('ui.price') }}</th><th>{{ __('ui.quantity') }}</th><th>{{ __('ui.total') }}</th></tr>
                    @foreach($order->items as $item)
                        <tr><td>{{ $item->product_name }} {{ $item->variant_name }}</td><td>{{ $item->sku }}</td><td>{{ number_format($item->unit_price, 3) }}</td><td>{{ $item->quantity }}</td><td>{{ number_format($item->line_total, 3) }}</td></tr>
                    @endforeach
                    @foreach(['subtotal' => $order->subtotal, 'delivery' => $order->delivery_fee, 'total' => $order->total] as $k => $v)
                        <tr><th colspan="4">{{ __("ui.$k") }}</th><td>{{ number_format($v, 3) }} د.ت</td></tr>
                    @endforeach
                </table>
            </div>
            <form class="box" method="post" action="{{ route('admin.orders.status', $order) }}">
                @csrf @method('PATCH')
                <label for="st">{{ __('ui.status') }}</label>
                <select id="st" name="status">@foreach(\App\Models\Order::STATUSES as $s)<option value="{{ $s }}" @selected($order->status === $s)>{{ __("ui.status_$s") }}</option>@endforeach</select>
                <label for="an" style="margin-top:.75rem">{{ __('ui.admin_notes') }}</label>
                <textarea id="an" name="admin_notes" rows="3">{{ $order->admin_notes }}</textarea>
                <button class="btn" style="margin-top:.75rem">{{ __('ui.update') }}</button>
            </form>
        </div>
    </div>
@endsection
