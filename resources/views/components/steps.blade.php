@unless(in_array($order->status, \App\Models\Order::CLOSED))
<ol class="steps">
    @php $flow = array_slice(\App\Models\Order::STATUSES, 0, 5); $at = array_search($order->status, $flow); @endphp
    @foreach($flow as $i => $step)<li class="{{ $i <= $at ? 'done' : '' }}">{{ __('ui.status_'.$step) }}</li>@endforeach
</ol>
@endunless
