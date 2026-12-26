@extends('layouts.store')
@section('title', $product->name())
@section('content')
    <div class="two">
        <div>
            <img id="main" class="main-img" src="{{ $product->primaryImage()?->url() ?? asset('img/placeholder.svg') }}" alt="{{ $product->name() }}">
            @if($product->images->count() > 1)
                <div class="thumbs">@foreach($product->images as $img)<img src="{{ $img->url() }}" alt="" onclick="document.getElementById('main').src=this.src">@endforeach</div>
            @endif
        </div>
        <div>
            <h1>{{ $product->name() }}</h1>
            @if($product->rating_count)<p><span class="stars">{{ str_repeat('★', (int) round($product->rating)) }}</span> {{ number_format($product->rating, 1) }} ({{ $product->rating_count }})</p>@endif
            <p><span class="price" style="font-size:1.7rem"><span id="price">{{ number_format($product->price, 3) }}</span> د.ت</span>
                @if($product->hasDiscount())<span class="old">{{ number_format($product->compare_price, 3) }}</span>@endif</p>
            <p style="margin:.75rem 0">{{ $product->shortDescription() }}</p>
            <table style="margin-bottom:1rem">
                @if($product->brand)<tr><th>{{ __('ui.brand') }}</th><td>{{ $product->brand->name }}</td></tr>@endif
                @if($product->category)<tr><th>{{ __('ui.category') }}</th><td>{{ $product->category->name() }}</td></tr>@endif
                @if($product->sku)<tr><th>{{ __('ui.sku') }}</th><td>{{ $product->sku }}</td></tr>@endif
                <tr><th>{{ __('ui.stock') }}</th><td>
                    @if($product->variants->isEmpty())
                        {{ ! $product->isInStock() ? __('ui.out_of_stock') : ($product->track_stock ? __('ui.stock_left', ['count' => $product->stock]) : __('ui.in_stock')) }}
                    @else
                        <span id="stock">{{ __('ui.choose_option') }}</span>
                    @endif
                </td></tr>
                <tr><th>{{ __('ui.delivery') }}</th><td>{{ __('ui.delivery_extra') }}</td></tr>
            </table>
            @if($product->variants->isNotEmpty() || $product->isInStock())
            <form action="{{ route('cart.add') }}" method="post" style="display:flex;gap:.75rem;flex-wrap:wrap;align-items:end">
                @csrf
                <input type="hidden" name="product_id" value="{{ $product->id }}">
                @if($product->variants->isNotEmpty())
                <div style="flex-basis:100%"><label for="variant">{{ __('ui.choose_option') }}</label>
                    <select id="variant" name="variant_id" required>
                        <option value="">{{ __('ui.choose_option') }}</option>
                        @foreach($product->variants as $v)
                            <option value="{{ $v->id }}" data-price="{{ number_format($v->price ?? $product->price, 3) }}"
                                data-stock="{{ ! $product->track_stock ? __('ui.in_stock') : ($v->stock > 0 ? __('ui.stock_left', ['count' => $v->stock]) : __('ui.out_of_stock')) }}"
                                @disabled($product->track_stock && $v->stock < 1)>{{ $v->name() }}</option>
                        @endforeach
                    </select>
                </div>
                @endif
                <input type="number" name="quantity" value="1" min="1" max="99" style="width:90px" aria-label="{{ __('ui.quantity') }}">
                <button class="btn">{{ __('ui.add_to_panier') }}</button>
            </form>
            @endif
        </div>
    </div>

    @if($product->description())
        <section class="block box"><h2>{{ __('ui.description') }}</h2><p>{!! nl2br(e($product->description())) !!}</p></section>
    @endif

    <section class="block two">
        <div class="box">
            <h2>{{ __('ui.reviews') }}</h2>
            @forelse($product->reviews as $r)
                <p style="margin-top:.75rem"><span class="stars">{{ str_repeat('★', $r->rating) }}</span> <strong>{{ $r->name }}</strong><br>{{ $r->comment }}</p>
            @empty
                <p class="meta">{{ __('ui.no_reviews') }}</p>
            @endforelse
        </div>
        <form class="box" method="post" action="{{ route('reviews.store', $product) }}">
            @csrf
            <h2>{{ __('ui.write_review') }}</h2>
            <div class="row">
                <div><label for="rn">{{ __('ui.name') }}</label><input id="rn" name="name" required maxlength="80" value="{{ old('name') }}"></div>
                <div><label for="rr">{{ __('ui.rating') }}</label><select id="rr" name="rating">@for($i = 5; $i >= 1; $i--)<option value="{{ $i }}">{{ str_repeat('★', $i) }}</option>@endfor</select></div>
            </div>
            <label for="rc">{{ __('ui.comment') }}</label><textarea id="rc" name="comment" rows="3" maxlength="1000">{{ old('comment') }}</textarea>
            <button class="btn alt" style="margin-top:.75rem">{{ __('ui.send') }}</button>
        </form>
    </section>

    @if($related->isNotEmpty())
        <section class="block">
            <div class="head"><h2>{{ __('ui.related') }}</h2></div>
            <div class="grid">@foreach($related as $product) @include('components.product-card') @endforeach</div>
        </section>
    @endif

    <script>
    document.getElementById('variant')?.addEventListener('change', e => {
        const o = e.target.selectedOptions[0];
        if (o.value) { document.getElementById('price').textContent = o.dataset.price; document.getElementById('stock').textContent = o.dataset.stock; }
    });
    </script>
@endsection
