<a href="{{ route('products.show', $product->slug) }}" class="card">
    <div class="pic">
        <img src="{{ $product->primaryImage()?->url() ?? asset('img/placeholder.svg') }}" alt="{{ $product->name() }}" loading="lazy">
        @if($product->hasDiscount())<span class="tag" dir="ltr">-{{ $product->discountPercent() }}%</span>@endif
    </div>
    <div class="body">
        <span class="meta">{{ $product->brand?->name ?? $product->category?->name() }}</span>
        <strong>{{ $product->name() }}</strong>
        @if($product->rating_count)<span class="meta"><span class="stars">{{ str_repeat('★', (int) round($product->rating)) }}</span> ({{ $product->rating_count }})</span>@endif
        <span class="price">{{ number_format($product->price, 3) }} د.ت
            @if($product->hasDiscount())<span class="old">{{ number_format($product->compare_price, 3) }}</span>@endif
        </span>
        <span class="meta {{ $product->isInStock() ? 'ok' : 'no' }}">
            {{ ! $product->isInStock() ? __('ui.out_of_stock') : ($product->track_stock ? __('ui.stock_left', ['count' => $product->stock]) : __('ui.in_stock')) }}
        </span>
    </div>
</a>
