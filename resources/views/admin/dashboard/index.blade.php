@extends('layouts.admin')
@section('title', __('ui.dashboard'))
@section('content')
    <div class="stats">
        @foreach(['today_orders' => $todayOrders, 'today_revenue' => number_format($todayRevenue, 3), 'month_revenue' => number_format($monthRevenue, 3), 'pending_orders' => $pendingOrders, 'low_stock' => $lowStock] as $k => $v)
            <div class="box">{{ __("ui.$k") }}<strong>{{ $v }}</strong></div>
        @endforeach
    </div>
    <div class="box"><h2>{{ __('ui.recent_orders') }}</h2>@include('admin.orders.table', ['list' => $recentOrders])</div>
    <div class="two">
        <div class="box"><h2>{{ __('ui.low_stock') }}</h2>
            <table>@forelse($lowStockProducts as $p)<tr><td><a href="{{ route('admin.products.edit', $p) }}">{{ $p->name() }}</a></td><td>{{ $p->stock }}</td></tr>@empty<tr><td>{{ __('ui.empty') }}</td></tr>@endforelse</table>
        </div>
        <div class="box"><h2>{{ __('ui.sales_14') }}</h2>
            <table><tr><th>{{ __('ui.date') }}</th><th>{{ __('ui.orders') }}</th><th>{{ __('ui.total') }}</th></tr>
                @foreach($salesByDay as $d)<tr><td>{{ $d->day }}</td><td>{{ $d->count }}</td><td>{{ number_format($d->total, 3) }}</td></tr>@endforeach
            </table>
        </div>
    </div>
@endsection
