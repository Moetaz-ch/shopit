@extends('layouts.admin')
@section('title', __('ui.orders'))
@section('content')
    <form class="box row">
        <input name="q" value="{{ request('q') }}" placeholder="{{ __('ui.search_orders') }}">
        <select name="status">
            <option value="">{{ __('ui.all_statuses') }}</option>
            @foreach(\App\Models\Order::STATUSES as $s)<option value="{{ $s }}" @selected(request('status') === $s)>{{ __("ui.status_$s") }}</option>@endforeach
        </select>
        <button class="btn">{{ __('ui.filter') }}</button>
    </form>
    <div class="box">@include('admin.orders.table', ['list' => $orders])</div>
    {{ $orders->links('components.pager') }}
@endsection
