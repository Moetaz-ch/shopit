@if($paginator->hasPages())
<nav class="pager">
    @unless($paginator->onFirstPage())<a class="btn" href="{{ $paginator->previousPageUrl() }}">{{ __('ui.previous') }}</a>@endunless
    <span>{{ $paginator->currentPage() }} / {{ $paginator->lastPage() }}</span>
    @if($paginator->hasMorePages())<a class="btn" href="{{ $paginator->nextPageUrl() }}">{{ __('ui.next') }}</a>@endif
</nav>
@endif
