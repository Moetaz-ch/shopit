@extends('layouts.store')
@section('title', $page->tr('title'))
@section('content')
    <article class="box"><h1>{{ $page->tr('title') }}</h1><p>{!! nl2br(e($page->tr('body'))) !!}</p></article>
@endsection
