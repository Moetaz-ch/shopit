@php
    use App\Models\Setting;
    $store = Setting::storeName();
    $cart = app(\App\Services\CartService::class);
    $rtl = app()->getLocale() === 'ar';
@endphp
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ $rtl ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', $store)</title>
    <link rel="stylesheet" href="{{ asset('css/store.css') }}">
    <style>:root{--primary:{{ Setting::primaryColor() }};--accent:{{ Setting::accentColor() }};--navbar:{{ Setting::get('navbar_color', '#14325c') }}}</style>
</head>
<body>
<header class="top">
    <div class="container">
        <a href="{{ route('home') }}" class="logo">
            @if($logo = Setting::logo())<img src="{{ $logo }}" alt="{{ $store }}">@else{{ $store }}@endif
        </a>
        <form class="search" action="{{ route('products.index') }}">
            <input type="search" name="q" value="{{ request('q') }}" placeholder="{{ __('ui.search') }}" aria-label="{{ __('ui.search') }}">
        </form>
        <nav class="links">
            <a href="{{ route('products.index') }}">{{ __('ui.products') }}</a>
            <a href="{{ route('order.track') }}">{{ __('ui.track') }}</a>
            <details class="panier">
                <summary>
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M3 9h18l-2 11H5L3 9Zm5 0 4-6 4 6M9 13v3m6-3v3"/></svg>
                    {{ __('ui.panier') }} <span class="count">{{ $cart->count() }}</span>
                </summary>
                <div class="drop">
                    @forelse($cart->items() as $item)
                        <p>{{ $item['name'] }} × {{ $item['quantity'] }}<br><strong>{{ number_format($item['unit_price'] * $item['quantity'], 3) }} د.ت</strong></p>
                    @empty
                        <p>{{ __('ui.panier_empty') }}</p>
                    @endforelse
                    <a class="btn" style="width:100%;margin-top:.75rem" href="{{ route('cart.index') }}">{{ __('ui.open_panier') }}</a>
                </div>
            </details>
            <span class="lang" dir="ltr">
                @foreach(['ar' => 'AR', 'fr' => 'FR', 'en' => 'EN'] as $code => $label)
                    <a href="{{ route('lang.switch', $code) }}" class="{{ app()->getLocale() === $code ? 'on' : '' }}">{{ $label }}</a>
                @endforeach
            </span>
        </nav>
    </div>
</header>
<main>
    <div class="container">
        @if(session('success'))<div class="alert">{{ session('success') }}</div>@endif
        @if(session('error'))<div class="alert err">{{ session('error') }}</div>@endif
        @if($errors->any())<div class="alert err">{{ $errors->first() }}</div>@endif
        @yield('content')
    </div>
</main>
<footer>
    <div class="container">
        <div class="cols">
            <div><h3>{{ $store }}</h3><p>{{ __('ui.perk_cod') }}</p><p>{{ Setting::get('address_'.app()->getLocale()) }}</p></div>
            <div><h3>{{ __('ui.categories') }}</h3>
                @foreach(\App\Models\Category::active()->orderBy('sort_order')->take(6)->get() as $c)
                    <a href="{{ route('products.index', ['category' => $c->slug]) }}">{{ $c->name() }}</a>
                @endforeach
            </div>
            <div><h3>{{ __('ui.information') }}</h3>
                @foreach(\App\Models\Page::where('is_active', true)->orderBy('sort_order')->get() as $p)
                    <a href="{{ route('page.show', $p->slug) }}">{{ $p->tr('title') }}</a>
                @endforeach
                <a href="{{ route('order.track') }}">{{ __('ui.track') }}</a>
            </div>
            <div><h3>{{ __('ui.contact') }}</h3>
                <p dir="ltr">{{ Setting::get('phone') }}</p><p>{{ Setting::get('email') }}</p>
                @if($wa = preg_replace('/\D/', '', (string) Setting::get('whatsapp')))<a href="https://wa.me/{{ $wa }}">WhatsApp</a>@endif
            </div>
        </div>
        <p style="margin-top:1.5rem;opacity:.7">&copy; {{ date('Y') }} {{ $store }}</p>
    </div>
</footer>
</body>
</html>
