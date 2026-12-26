@extends('layouts.store')

@section('content')
    @if($slides->isNotEmpty())
    <div class="hero">
        <div class="track" id="track">
            @foreach($slides as $i => $slide)
                <div class="slide">
                    <img class="{{ $slide->image ? '' : 'art' }}" src="{{ $slide->image ? asset('storage/'.$slide->image) : asset('img/slide-'.($i % 3 + 1).'.svg') }}" alt="">
                    <div class="txt">
                        <h2>{{ $slide->tr('title') }}</h2>
                        <p>{{ $slide->tr('subtitle') }}</p>
                        @if($slide->link)<a class="btn" href="{{ $slide->link }}">{{ __('ui.view_all') }}</a>@endif
                    </div>
                </div>
            @endforeach
        </div>
        @if($slides->count() > 1)
        <div class="nav">
            <button type="button" data-step="-1" aria-label="{{ __('ui.previous') }}">{{ app()->getLocale() === 'ar' ? '›' : '‹' }}</button>
            <button type="button" data-step="1" aria-label="{{ __('ui.next') }}">{{ app()->getLocale() === 'ar' ? '‹' : '›' }}</button>
        </div>
        @endif
    </div>
    @endif
    <div class="perks"><span>{{ __('ui.perk_cod') }}</span><span>{{ __('ui.perk_delivery') }}</span><span>{{ __('ui.perk_call') }}</span></div>

    <section class="block">
        <div class="head"><h2>{{ __('ui.categories') }}</h2></div>
        <div class="chips">
            @foreach($categories as $c)
                <a class="chip" href="{{ route('products.index', ['category' => $c->slug]) }}">{{ $c->name() }}<small>{{ $c->products_count }}</small></a>
            @endforeach
        </div>
    </section>

    <section class="block">@include('components.filters')</section>

    @foreach(['picks' => [$featured, []], 'sale' => [$sale, ['sale' => 1]], 'new' => [$latest, []]] as $key => [$list, $query])
        @if($list->isNotEmpty())
        <section class="block">
            <div class="head"><h2>{{ __('ui.'.$key) }}</h2><a href="{{ route('products.index', $query) }}">{{ __('ui.view_all') }}</a></div>
            <div class="grid">@foreach($list as $product) @include('components.product-card') @endforeach</div>
        </section>
        @endif
    @endforeach

    @if($brands->isNotEmpty())
    <section class="block">
        <div class="head"><h2>{{ __('ui.brands') }}</h2></div>
        <div class="chips">
            @foreach($brands as $b)
                <a class="chip" href="{{ route('products.index', ['brand' => $b->slug]) }}">
                    @if($b->image)<img src="{{ asset('storage/'.$b->image) }}" alt="">@endif{{ $b->name }}
                </a>
            @endforeach
        </div>
    </section>
    @endif

    <script>
    (() => {
        const track = document.getElementById('track');
        if (!track || track.children.length < 2) return;
        const sign = document.documentElement.dir === 'rtl' ? -1 : 1, n = track.children.length;
        const go = step => {
            const i = (Math.round(Math.abs(track.scrollLeft) / track.clientWidth) + step + n) % n;
            track.scrollTo({left: sign * i * track.clientWidth, behavior: 'smooth'});
        };
        document.querySelectorAll('[data-step]').forEach(b => b.onclick = () => go(+b.dataset.step));
        if (!matchMedia('(prefers-reduced-motion: reduce)').matches) {
            setInterval(() => { if (!track.parentElement.matches(':hover, :focus-within')) go(1); }, 6000);
        }
    })();
    </script>
@endsection
