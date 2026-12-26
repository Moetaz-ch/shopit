@extends('layouts.store')
@section('title', __('ui.panier'))
@section('content')
    <h1>{{ __('ui.panier') }}</h1>
    @if(empty($items))
        <p>{{ __('ui.panier_empty') }}</p>
        <a href="{{ route('products.index') }}" class="btn" style="margin-top:1rem">{{ __('ui.continue') }}</a>
    @else
        <div class="box" style="overflow:auto">
            <table>
                <tr><th>{{ __('ui.product') }}</th><th>{{ __('ui.price') }}</th><th>{{ __('ui.quantity') }}</th><th>{{ __('ui.total') }}</th><th></th></tr>
                @foreach($items as $key => $item)
                    <tr>
                        <td style="display:flex;gap:.75rem;align-items:center">
                            <img src="{{ $item['image'] ? asset('storage/'.$item['image']) : asset('img/placeholder.svg') }}" alt="" width="56" height="56" style="border-radius:8px;object-fit:cover">
                            <span>{{ $item['name'] }}<br><span class="meta">{{ $item['variant_name'] }}</span></span>
                        </td>
                        <td>{{ number_format($item['unit_price'], 3) }}</td>
                        <td>
                            <form action="{{ route('cart.update') }}" method="post">
                                @csrf <input type="hidden" name="key" value="{{ $key }}">
                                <input type="number" name="quantity" value="{{ $item['quantity'] }}" min="0" max="99" style="width:80px" aria-label="{{ __('ui.quantity') }}" onchange="this.form.submit()">
                            </form>
                        </td>
                        <td>{{ number_format($item['unit_price'] * $item['quantity'], 3) }} د.ت</td>
                        <td>
                            <form action="{{ route('cart.remove') }}" method="post">
                                @csrf <input type="hidden" name="key" value="{{ $key }}">
                                <button class="no" style="background:none;border:0;cursor:pointer">{{ __('ui.delete') }}</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </table>
        </div>
        <div class="head" style="margin-top:1.5rem;align-items:center">
            <strong>{{ __('ui.subtotal') }}: {{ number_format($subtotal, 3) }} د.ت</strong>
            <a href="{{ route('checkout.index') }}" class="btn">{{ __('ui.checkout') }}</a>
        </div>
    @endif
@endsection
