@php $store = \App\Models\Setting::storeName(); $notif = \App\Services\AdminNotifications::get(); @endphp
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') | {{ $store }}</title>
    <link rel="stylesheet" href="{{ asset('css/store.css') }}">
    <style>
        :root{--primary:#14325c;--accent:#ffc43d;--navbar:#14325c}
        body{display:flex;min-height:100vh}
        aside{width:220px;flex-shrink:0;background:var(--navbar);color:#dbe3f0;padding:1.25rem .75rem}
        aside a{display:block;padding:.45rem .75rem;border-radius:8px}aside a.on,aside a:hover{background:rgba(255,255,255,.14);color:#fff}
        .work{flex:1;min-width:0}
        .bar{display:flex;justify-content:space-between;align-items:center;gap:1rem;background:#fff;border-bottom:1px solid var(--line);padding:.6rem 1.25rem}
        .pad{padding:1.25rem}.pad .box{margin-bottom:1.25rem;overflow:auto}table{font-size:.9rem;margin-top:.5rem}
        .stats{display:grid;grid-template-columns:repeat(auto-fit,minmax(170px,1fr));gap:1rem;margin-bottom:1.25rem}.stats .box{margin:0}.stats strong{display:block;font-size:1.6rem}
        .badge{display:inline-block;padding:0 .55rem;border-radius:999px;font-size:.78rem;font-weight:700;background:#e8edf5;white-space:nowrap}
        .badge-pending{background:#fef3c7;color:#92400e}.badge-confirmed,.badge-processing,.badge-shipped{background:#dbeafe;color:#1e40af}.badge-delivered{background:#dcfce7;color:#166534}.badge-cancelled,.badge-returned{background:#fee2e2;color:#991b1b}
        .btn.sm{padding:.2rem .7rem;font-size:.82rem}.thumb{width:44px;height:44px;border-radius:8px;object-fit:cover}
        @media(max-width:800px){body{display:block}aside{width:100%;display:flex;flex-wrap:wrap;gap:.25rem}}
    </style>
</head>
<body>
<aside>
    <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'on' : '' }}"><strong>{{ $store }}</strong><br>{{ __('ui.dashboard') }}</a>
    @foreach(['orders', 'products', 'categories'] as $k)
        <a href="{{ route("admin.$k.index") }}" class="{{ request()->routeIs("admin.$k.*") ? 'on' : '' }}">{{ __("ui.$k") }}</a>
    @endforeach
    @foreach(['brands', 'slides', 'pages'] as $k)
        <a href="{{ route('admin.content.index', $k) }}" class="{{ request()->route('type') === $k ? 'on' : '' }}">{{ __("ui.$k") }}</a>
    @endforeach
    <a href="{{ route('admin.reviews.index') }}" class="{{ request()->routeIs('admin.reviews.*') ? 'on' : '' }}">{{ __('ui.reviews') }}</a>
    <a href="{{ route('admin.settings.index') }}" class="{{ request()->routeIs('admin.settings.*') ? 'on' : '' }}">{{ __('ui.settings') }}</a>
    <a href="{{ route('home') }}" target="_blank">{{ __('ui.view_store') }}</a>
    <form action="{{ route('admin.logout') }}" method="post">@csrf<button class="btn sm">{{ __('auth.logout') }}</button></form>
</aside>
<div class="work">
    <div class="bar">
        <strong>@yield('title')</strong>
        <div class="links">
            <span class="lang" dir="ltr">@foreach(['ar' => 'AR', 'fr' => 'FR', 'en' => 'EN'] as $code => $label)<a href="{{ route('lang.switch', $code) }}" class="{{ app()->getLocale() === $code ? 'on' : '' }}">{{ $label }}</a>@endforeach</span>
            <details class="panier">
                <summary aria-label="{{ __('ui.notifications') }}">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M6 9a6 6 0 0 1 12 0c0 6 2 8 2 8H4s2-2 2-8Zm4 11a2 2 0 0 0 4 0"/></svg>
                    <span class="count" id="ncount">{{ $notif['count'] }}</span>
                </summary>
                <div class="drop" id="nlist">
                    @forelse($notif['items'] as $n)
                        <a href="{{ $n['url'] }}" style="display:block;margin-bottom:.6rem"><strong>{{ $n['title'] }}</strong><br><span class="meta">{{ $n['text'] }}</span></a>
                    @empty
                        <p>{{ __('ui.no_notifications') }}</p>
                    @endforelse
                </div>
            </details>
        </div>
    </div>
    <div class="pad">
        @if(session('success'))<div class="alert">{{ session('success') }}</div>@endif
        @if($errors->any())<div class="alert err">{{ $errors->first() }}</div>@endif
        @yield('content')
    </div>
</div>
<script>
setInterval(async () => {
    const res = await fetch(@json(route('admin.notifications')), {headers: {Accept: 'application/json'}});
    if (!res.ok || !res.headers.get('content-type').includes('json')) return;
    const data = await res.json();
    document.getElementById('ncount').textContent = data.count;
    if (!data.items.length) return;
    document.getElementById('nlist').replaceChildren(...data.items.map(n => {
        const a = document.createElement('a'), b = document.createElement('strong'), s = document.createElement('div');
        a.href = n.url; a.style.cssText = 'display:block;margin-bottom:.6rem';
        b.textContent = n.title; s.textContent = n.text; s.className = 'meta';
        a.append(b, s); return a;
    }));
}, 30000);
</script>
</body>
</html>
