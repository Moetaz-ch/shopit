@extends('layouts.admin')
@section('title', __('ui.reviews'))
@section('content')
    <div class="box">
        <table>
            <tr><th>{{ __('ui.product') }}</th><th>{{ __('ui.customer') }}</th><th>{{ __('ui.rating') }}</th><th>{{ __('ui.comment') }}</th><th>{{ __('ui.date') }}</th><th>{{ __('ui.status') }}</th><th>{{ __('ui.actions') }}</th></tr>
            @forelse($reviews as $r)
                <tr>
                    <td>{{ $r->product?->name() }}</td><td>{{ $r->name }}</td><td class="stars">{{ str_repeat('★', $r->rating) }}</td><td>{{ $r->comment }}</td><td>{{ $r->created_at->format('d/m/Y') }}</td>
                    <td><span class="badge badge-{{ $r->is_approved ? 'delivered' : 'pending' }}">{{ $r->is_approved ? __('ui.approved') : __('ui.awaiting') }}</span></td>
                    <td style="white-space:nowrap">
                        <form style="display:inline" method="post" action="{{ route('admin.reviews.toggle', $r) }}">@csrf @method('PATCH')<button class="btn sm">{{ $r->is_approved ? __('ui.hide') : __('ui.approve') }}</button></form>
                        <form style="display:inline" method="post" action="{{ route('admin.reviews.destroy', $r) }}" onsubmit="return confirm(@js(__('ui.confirm_delete')))">@csrf @method('DELETE')<button class="btn sm">{{ __('ui.delete') }}</button></form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7">{{ __('ui.empty') }}</td></tr>
            @endforelse
        </table>
    </div>
    {{ $reviews->links('components.pager') }}
@endsection
