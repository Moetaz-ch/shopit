<form action="{{ route('products.index') }}" class="box" style="margin-bottom:1.5rem">
    <div class="row">
        <div><label for="fq">{{ __('ui.search') }}</label><input id="fq" name="q" value="{{ request('q') }}"></div>
        @foreach(['category' => $categories, 'brand' => $brands] as $key => $options)
            <div><label for="f{{ $key }}">{{ __('ui.'.$key) }}</label>
                <select id="f{{ $key }}" name="{{ $key }}">
                    <option value="">{{ __('ui.all') }}</option>
                    @foreach($options as $o)
                        <option value="{{ $o->slug }}" @selected(request($key) === $o->slug)>{{ $key === 'brand' ? $o->name : $o->name() }}</option>
                    @endforeach
                </select>
            </div>
        @endforeach
        <div><label for="fmin">{{ __('ui.min_price') }}</label><input id="fmin" type="number" min="0" step="any" name="min" value="{{ request('min') }}"></div>
        <div><label for="fmax">{{ __('ui.max_price') }}</label><input id="fmax" type="number" min="0" step="any" name="max" value="{{ request('max') }}"></div>
        <div><label for="fsort">{{ __('ui.sort') }}</label>
            <select id="fsort" name="sort">
                @foreach(['new', 'price_asc', 'price_desc', 'rating'] as $s)
                    <option value="{{ $s }}" @selected(request('sort') === $s)>{{ __('ui.sort_'.$s) }}</option>
                @endforeach
            </select>
        </div>
    </div>
    <div style="display:flex;gap:1.25rem;flex-wrap:wrap;align-items:center">
        <label class="check"><input type="checkbox" name="stock" value="1" @checked(request('stock'))> {{ __('ui.only_stock') }}</label>
        <label class="check"><input type="checkbox" name="sale" value="1" @checked(request('sale'))> {{ __('ui.only_sale') }}</label>
        <button class="btn alt">{{ __('ui.filter') }}</button>
        <a href="{{ route('products.index') }}">{{ __('ui.reset') }}</a>
    </div>
</form>
