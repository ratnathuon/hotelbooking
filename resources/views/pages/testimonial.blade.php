@extends('layouts.app')

@section('header')
    @include('partials.page-header', [
        'title' => 'Testimonial',
        'breadcrumb' => 'Testimonial',
        'parentLabel' => 'Pages',
        'parentRoute' => route('pages.testimonial'),
    ])
@endsection

@section('content')
    @include('partials.testimonials', ['marginClass' => 'mt-5', 'bottomMargin' => true])
@endsection
