@extends('layouts.admin')
@section('title', $product->exists ? __('ui.edit') : __('ui.add'))
@section('content')
    <form class="box" method="post" enctype="multipart/form-data" action="{{ $product->exists ? route('admin.products.update', $product) : route('admin.products.store') }}">
        @csrf @if($product->exists) @method('PUT') @endif
        <div class="row">
            @foreach(['ar', 'fr', 'en'] as $l)
                <div><label>{{ __('ui.name') }} {{ strtoupper($l) }}</label><input name="name_{{ $l }}" required value="{{ old("name_$l", $product->{"name_$l"}) }}"></div>
            @endforeach
        </div>
        <div class="row">
            <div><label>{{ __('ui.category') }}</label><select name="category_id"><option value=""></option>@foreach($categories as $c)<option value="{{ $c->id }}" @selected(old('category_id', $product->category_id) == $c->id)>{{ $c->name() }}</option>@endforeach</select></div>
            <div><label>{{ __('ui.brand') }}</label><select name="brand_id"><option value=""></option>@foreach($brands as $b)<option value="{{ $b->id }}" @selected(old('brand_id', $product->brand_id) == $b->id)>{{ $b->name }}</option>@endforeach</select></div>
            <div><label>{{ __('ui.sku') }}</label><input name="sku" value="{{ old('sku', $product->sku) }}"></div>
        </div>
        <div class="row">
            <div><label>{{ __('ui.price') }} (TND)</label><input type="number" step="0.001" min="0" name="price" required value="{{ old('price', $product->price) }}"></div>
            <div><label>{{ __('ui.compare_price') }}</label><input type="number" step="0.001" min="0" name="compare_price" value="{{ old('compare_price', $product->compare_price) }}"></div>
            <div><label>{{ __('ui.stock') }}</label><input type="number" min="0" name="stock" required value="{{ old('stock', $product->stock ?? 0) }}"></div>
            <div><label>{{ __('ui.sort_order') }}</label><input type="number" min="0" name="sort_order" value="{{ old('sort_order', $product->sort_order ?? 0) }}"></div>
        </div>
        <div class="row">
            @foreach(['track_stock' => true, 'is_active' => true, 'is_featured' => false] as $k => $default)
                <label class="check"><input type="checkbox" name="{{ $k }}" value="1" @checked($product->exists ? $product->$k : $default)> {{ __('ui.'.['track_stock' => 'track_stock', 'is_active' => 'active', 'is_featured' => 'featured'][$k]) }}</label>
            @endforeach
        </div>
        @foreach(['short_description' => 2, 'description' => 4] as $field => $rows)
            <div class="row">
                @foreach(['ar', 'fr', 'en'] as $l)
                    <div><label>{{ __("ui.$field") }} {{ strtoupper($l) }}</label><textarea name="{{ $field }}_{{ $l }}" rows="{{ $rows }}">{{ old($field.'_'.$l, $product->{$field.'_'.$l}) }}</textarea></div>
                @endforeach
            </div>
        @endforeach
        <label>{{ __('ui.image') }} ({{ __('ui.images_help') }})</label>
        <input type="file" name="images[]" multiple accept="image/jpeg,image/png,image/webp">
        <div style="display:flex;gap:.75rem;flex-wrap:wrap;margin:.75rem 0">
            @foreach($product->images as $img)
                <label class="check"><img class="thumb" src="{{ $img->url() }}" alt=""><input type="checkbox" name="remove_images[]" value="{{ $img->id }}"> {{ __('ui.remove_image') }}</label>
            @endforeach
        </div>
        <button class="btn">{{ __('ui.save') }}</button> <a href="{{ route('admin.products.index') }}">{{ __('ui.cancel') }}</a>
    </form>
@endsection
