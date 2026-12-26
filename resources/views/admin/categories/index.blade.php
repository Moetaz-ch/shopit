@extends('layouts.admin')
@section('title', __('ui.categories'))
@section('content')
    @php $editing = $categories->firstWhere('id', (int) request('edit')); @endphp
    <form class="box" method="post" action="{{ $editing ? route('admin.categories.update', $editing) : route('admin.categories.store') }}">
        @csrf @if($editing) @method('PUT') @endif
        <div class="row">
            @foreach(['ar', 'fr', 'en'] as $l)
                <div><label>{{ __('ui.name') }} {{ strtoupper($l) }}</label><input name="name_{{ $l }}" required value="{{ old("name_$l", $editing?->{"name_$l"}) }}"></div>
            @endforeach
            <div><label>{{ __('ui.sort_order') }}</label><input type="number" min="0" name="sort_order" value="{{ $editing?->sort_order ?? 0 }}"></div>
            <label class="check"><input type="checkbox" name="is_active" value="1" @checked($editing?->is_active ?? true)> {{ __('ui.active') }}</label>
            <button class="btn">{{ $editing ? __('ui.save') : __('ui.add') }}</button>
        </div>
    </form>
    <div class="box">
        <table>
            <tr><th>{{ __('ui.name') }} AR</th><th>FR</th><th>EN</th><th>{{ __('ui.products') }}</th><th>{{ __('ui.sort_order') }}</th><th>{{ __('ui.active') }}</th><th>{{ __('ui.actions') }}</th></tr>
            @foreach($categories as $c)
                <tr><td>{{ $c->name_ar }}</td><td>{{ $c->name_fr }}</td><td>{{ $c->name_en }}</td><td>{{ $c->products_count }}</td><td>{{ $c->sort_order }}</td><td>{{ $c->is_active ? __('ui.yes') : __('ui.no') }}</td>
                    <td style="white-space:nowrap"><a class="btn sm" href="?edit={{ $c->id }}">{{ __('ui.edit') }}</a>
                        <form style="display:inline" method="post" action="{{ route('admin.categories.destroy', $c) }}" onsubmit="return confirm(@js(__('ui.confirm_delete')))">@csrf @method('DELETE')<button class="btn sm">{{ __('ui.delete') }}</button></form></td></tr>
            @endforeach
        </table>
    </div>
@endsection
