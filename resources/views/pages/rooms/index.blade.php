@extends('layouts.app')

@section('header')
    @include('partials.page-header', [
        'title' => 'Rooms',
        'breadcrumb' => 'Rooms',
        'parentLabel' => 'Pages',
        'parentRoute' => route('pages.room_index'),
    ])
@endsection

@section('content')
    @include('partials.rooms-grid', ['roomTypes' => $roomTypes ?? [], 'defaultLimit' => 6])

    @include('partials.testimonials', ['marginClass' => 'mt-5', 'bottomMargin' => true])
@endsection
