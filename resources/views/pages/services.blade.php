@extends('layouts.app')

@section('header')
    @include('partials.page-header', [
        'title' => 'Services',
        'breadcrumb' => 'Services',
        'parentLabel' => 'Pages',
        'parentRoute' => route('pages.services'),
    ])
@endsection

@section('content')
    @include('partials.services-grid', ['services' => $services ?? []])

    @include('partials.testimonials', ['marginClass' => 'mt-5', 'bottomMargin' => true])
@endsection
