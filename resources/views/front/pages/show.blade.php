@extends('front.layout.layout')

@section('title', $page->meta_title ?? $page->title)
@section('meta_description', $page->meta_description ?? '')
@section('meta_keywords', $page->meta_keywords ?? '')

@section('content')
    <div class="container mt-4">
        <div class="row">
            <div class="col-12">
                <h1>{{ $page->title }}</h1>
                <div class="mt-3">{!! $page->description !!}</div>
            </div>
        </div>
    </div>
@endsection
