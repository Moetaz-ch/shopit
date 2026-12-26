@extends('layouts.store')
@section('title', __('ui.track'))
@section('content')
    <h1>{{ __('ui.track') }}</h1>
    <form action="{{ route('order.track.search') }}" method="post" class="box" style="max-width:480px">
        @csrf
        <div class="row"><div><label for="on">{{ __('messages.order_number') }}</label><input id="on" name="order_number" required value="{{ request('order_number') }}" placeholder="SH-20260101-0001"></div></div>
        <div class="row"><div><label for="ph">{{ __('ui.phone') }}</label><input id="ph" type="tel" name="phone" required value="{{ request('phone') }}"></div></div>
        <button class="btn">{{ __('ui.track') }}</button>
    </form>
    @isset($searched)
        @if($order)
            <div class="box" style="margin-top:1.5rem">
                <h2>{{ $order->order_number }}: {{ $order->statusLabel() }}</h2>
                @include('components.steps')
                <table>
                    @foreach($order->items as $item)<tr><td>{{ $item->product_name }} × {{ $item->quantity }}</td><td>{{ number_format($item->line_total, 3) }}</td></tr>@endforeach
                    <tr><th>{{ __('ui.total') }}</th><td><strong>{{ number_format($order->total, 3) }} د.ت</strong></td></tr>
                    <tr><th>{{ __('ui.date') }}</th><td>{{ $order->created_at->format('d/m/Y H:i') }}</td></tr>
                </table>
            </div>
        @else
            <div class="alert err" style="margin-top:1rem">{{ __('ui.not_found') }}</div>
        @endif
    @endisset
@endsection
