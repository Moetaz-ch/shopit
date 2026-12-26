@extends('layouts.store')
@section('title', __('ui.checkout'))
@section('content')
    <h1>{{ __('ui.checkout') }}</h1>
    <div class="two">
        <form action="{{ route('checkout.store') }}" method="post" class="box">
            @csrf
            @foreach([
                ['first_name' => [__('ui.first_name'), 'text', true], 'last_name' => [__('ui.last_name'), 'text', true]],
                ['customer_phone' => [__('checkout.phone'), 'tel', true], 'phone2' => [__('ui.phone2'), 'tel', false]],
                ['customer_email' => [__('checkout.email'), 'email', false]],
            ] as $group)
                <div class="row">
                    @foreach($group as $name => [$label, $type, $required])
                        <div><label for="{{ $name }}">{{ $label }}</label>
                            <input id="{{ $name }}" type="{{ $type }}" name="{{ $name }}" value="{{ old($name) }}" @required($required)></div>
                    @endforeach
                </div>
            @endforeach
            <div class="row">
                <div><label for="gov">{{ __('checkout.governorate') }}</label>
                    <select id="gov" name="governorate_id" required>
                        <option value="">{{ __('checkout.governorate') }}</option>
                        @foreach($governorates as $g)
                            <option value="{{ $g->id }}" data-fee="{{ $g->delivery_fee }}" @selected(old('governorate_id') == $g->id)>{{ $g->name() }} ({{ number_format($g->delivery_fee, 3) }} د.ت)</option>
                        @endforeach
                    </select></div>
                <div><label for="city">{{ __('checkout.city') }}</label><input id="city" name="city" required value="{{ old('city') }}"></div>
                <div><label for="zip">{{ __('ui.postal_code') }}</label><input id="zip" name="postal_code" maxlength="10" value="{{ old('postal_code') }}"></div>
            </div>
            <div class="row"><div><label for="addr">{{ __('checkout.address') }}</label><textarea id="addr" name="address" rows="2" required maxlength="255">{{ old('address') }}</textarea></div></div>
            <div class="row"><div><label for="notes">{{ __('checkout.notes') }}</label><textarea id="notes" name="notes" rows="2">{{ old('notes') }}</textarea></div></div>
            <p class="alert">{{ __('checkout.cod_only') }}</p>
            <button class="btn" style="width:100%">{{ __('messages.place_order') }}</button>
        </form>
        <div class="box">
            <h2>{{ __('ui.panier') }}</h2>
            <table>
                @foreach($items as $item)
                    <tr><td>{{ $item['name'] }} {{ $item['variant_name'] }} × {{ $item['quantity'] }}</td><td>{{ number_format($item['unit_price'] * $item['quantity'], 3) }}</td></tr>
                @endforeach
                <tr><th>{{ __('ui.subtotal') }}</th><td>{{ number_format($subtotal, 3) }} د.ت</td></tr>
                <tr><th>{{ __('ui.delivery') }}</th><td><span id="fee">0.000</span> د.ت</td></tr>
                <tr><th>{{ __('ui.total') }}</th><td><strong><span id="total">{{ number_format($subtotal, 3) }}</span> د.ت</strong></td></tr>
            </table>
        </div>
    </div>
    <script>
    (() => {
        const gov = document.getElementById('gov'), subtotal = {{ (float) $subtotal }};
        const update = () => {
            const fee = parseFloat(gov.selectedOptions[0].dataset.fee || 0);
            document.getElementById('fee').textContent = fee.toFixed(3);
            document.getElementById('total').textContent = (subtotal + fee).toFixed(3);
        };
        gov.onchange = update; update();
    })();
    </script>
@endsection
