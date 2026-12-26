@extends('layouts.store')
@section('title', __('ui.products'))
@section('content')
    <h1>{{ __('ui.products') }}</h1>
    @include('components.filters')
    <p class="meta" style="margin-bottom:1rem">{{ __('ui.results', ['count' => $products->total()]) }}</p>
    <div class="grid">
        @forelse($products as $product) @include('components.product-card') @empty <p>{{ __('ui.no_products') }}</p> @endforelse
    </div>
    {{ $products->links('components.pager') }}
@endsection
