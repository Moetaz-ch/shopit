<table>
    <tr>@foreach(['order', 'first_name', 'last_name', 'phone', 'location', 'items', 'total', 'status', 'date'] as $h)<th>{{ __("ui.$h") }}</th>@endforeach<th></th></tr>
    @forelse($list as $order)
        <tr>
            <td dir="ltr">{{ $order->order_number }}</td>
            <td>{{ $order->first_name ?: $order->customer_name }}</td>
            <td>{{ $order->last_name }}</td>
            <td dir="ltr"><a href="tel:{{ $order->customer_phone }}">{{ $order->customer_phone }}</a></td>
            <td>{{ $order->governorate?->name() }}<br><span class="meta">{{ $order->city }}</span></td>
            <td>{{ $order->items->sum('quantity') }}</td>
            <td>{{ number_format($order->total, 3) }}</td>
            <td><span class="badge badge-{{ $order->status }}">{{ $order->statusLabel() }}</span></td>
            <td>{{ $order->created_at->format('d/m/Y H:i') }}</td>
            <td><a class="btn sm" href="{{ route('admin.orders.show', $order) }}">{{ __('ui.view') }}</a></td>
        </tr>
    @empty
        <tr><td colspan="10">{{ __('ui.empty') }}</td></tr>
    @endforelse
</table>
