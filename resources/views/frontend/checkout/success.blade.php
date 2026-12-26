@extends('layouts.store')

@section('title', __('messages.thank_you'))

@section('content')
    <div class="box" style="padding:2rem;text-align:center;max-width:520px;margin:2rem auto">
        <div style="font-size:3rem;margin-bottom:0.5rem">✓</div>
        <h1 style="font-size:1.5rem;margin-bottom:0.5rem">{{ __('messages.thank_you') }}</h1>
        <p style="color:#64748b;margin-bottom:1rem">{{ __('messages.we_will_contact') }}</p>
        <p style="font-size:1.1rem;margin-bottom:1.5rem">
            <strong>{{ __('messages.order_number') }}:</strong><br>
            <span style="font-family:monospace;font-size:1.3rem;color:var(--primary)">{{ $order->order_number }}</span>
        </p>
        <p style="margin-bottom:0.5rem">{{ $order->customer_name }}<br>{{ $order->customer_phone }}</p>
        <p style="font-weight:700;margin-bottom:1.5rem">{{ number_format($order->total, 3) }} د.ت ({{ __('messages.cod') }})</p>
        <a href="{{ route('home') }}" class="btn">{{ __('messages.continue_shopping') }}</a>
    </div>
@endsection
