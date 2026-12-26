@extends('layouts.admin')
@section('title', __('ui.products'))
@section('content')
    <form class="box row">
        <input name="q" value="{{ request('q') }}" placeholder="{{ __('ui.search') }}">
        <button class="btn alt">{{ __('ui.filter') }}</button>
        <a class="btn" href="{{ route('admin.products.create') }}">{{ __('ui.add') }}</a>
    </form>
    <div class="box">
        <table>
            <tr>@foreach(['image', 'name', 'sku', 'category', 'brand', 'price', 'compare_price', 'stock', 'sold', 'rating', 'active', 'actions'] as $h)<th>{{ __("ui.$h") }}</th>@endforeach</tr>
            @forelse($products as $p)
                <tr>
                    <td><img class="thumb" src="{{ $p->primaryImage()?->url() ?? asset('img/placeholder.svg') }}" alt=""></td>
                    <td>{{ $p->name() }}</td><td>{{ $p->sku }}</td><td>{{ $p->category?->name() }}</td><td>{{ $p->brand?->name }}</td>
                    <td>{{ number_format($p->price, 3) }}</td><td>{{ $p->compare_price ? number_format($p->compare_price, 3) : '' }}</td>
                    <td class="{{ $p->track_stock && $p->stock <= 5 ? 'no' : '' }}">{{ $p->track_stock ? $p->stock : '∞' }}</td>
                    <td>{{ (int) $p->sold }}</td>
                    <td>{{ $p->rating_count ? number_format($p->rating, 1).' ★ ('.$p->rating_count.')' : '' }}</td>
                    <td>{{ $p->is_active ? __('ui.yes') : __('ui.no') }}</td>
                    <td style="white-space:nowrap">
                        <a class="btn sm" href="{{ route('admin.products.edit', $p) }}">{{ __('ui.edit') }}</a>
                        <form style="display:inline" method="post" action="{{ route('admin.products.destroy', $p) }}" onsubmit="return confirm(@js(__('ui.confirm_delete')))">@csrf @method('DELETE')<button class="btn sm">{{ __('ui.delete') }}</button></form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="12">{{ __('ui.empty') }}</td></tr>
            @endforelse
        </table>
    </div>
    {{ $products->links('components.pager') }}
@endsection
