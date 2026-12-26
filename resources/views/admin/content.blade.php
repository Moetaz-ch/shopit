@extends('layouts.admin')
@section('title', __("ui.$type"))
@section('content')
    <form class="box" method="post" enctype="multipart/form-data" action="{{ route('admin.content.save', ['type' => $type, 'id' => $editing?->id]) }}">
        @csrf
        <div class="row">
            @foreach($fields as $f)
                @php
                    [$base, $lang] = preg_match('/^(\w+)_(ar|fr|en)$/', $f, $m) ? [$m[1], strtoupper($m[2])] : [$f, ''];
                @endphp
                <div><label>{{ __("ui.$base") }} {{ $lang }}</label>
                    @if($f === 'image')
                        <input type="file" name="image" accept="image/jpeg,image/png,image/webp">
                    @elseif($base === 'body')
                        <textarea name="{{ $f }}" rows="6">{{ old($f, $editing?->$f) }}</textarea>
                    @else
                        <input name="{{ $f }}" value="{{ old($f, $editing?->$f) }}">
                    @endif
                </div>
            @endforeach
            <div><label>{{ __('ui.sort_order') }}</label><input type="number" min="0" name="sort_order" value="{{ $editing?->sort_order ?? 0 }}"></div>
            <label class="check"><input type="checkbox" name="is_active" value="1" @checked($editing?->is_active ?? true)> {{ __('ui.active') }}</label>
        </div>
        <button class="btn">{{ $editing ? __('ui.save') : __('ui.add') }}</button>
    </form>
    <div class="box">
        <table>
            <tr><th>{{ $type === 'brands' ? __('ui.name') : __('ui.title') }}</th><th>{{ __('ui.image') }}</th><th>{{ __('ui.sort_order') }}</th><th>{{ __('ui.active') }}</th><th>{{ __('ui.actions') }}</th></tr>
            @forelse($rows as $row)
                <tr>
                    <td>{{ $type === 'brands' ? $row->name : $row->tr('title') }}</td>
                    <td>@if($row->image)<img class="thumb" src="{{ asset('storage/'.$row->image) }}" alt="">@endif</td>
                    <td>{{ $row->sort_order }}</td><td>{{ $row->is_active ? __('ui.yes') : __('ui.no') }}</td>
                    <td style="white-space:nowrap"><a class="btn sm" href="?edit={{ $row->id }}">{{ __('ui.edit') }}</a>
                        <form style="display:inline" method="post" action="{{ route('admin.content.destroy', [$type, $row->id]) }}" onsubmit="return confirm(@js(__('ui.confirm_delete')))">@csrf @method('DELETE')<button class="btn sm">{{ __('ui.delete') }}</button></form></td>
                </tr>
            @empty
                <tr><td colspan="5">{{ __('ui.empty') }}</td></tr>
            @endforelse
        </table>
    </div>
@endsection
