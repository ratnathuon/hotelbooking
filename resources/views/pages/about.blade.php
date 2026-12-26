@extends('layouts.app')

@section('header')
    @include('partials.page-header', [
        'title' => 'About Us',
        'breadcrumb' => 'About',
        'parentLabel' => 'Pages',
        'parentRoute' => route('pages.about'),
    ])
@endsection

@section('content')
    @include('partials.about-section')

    @include('partials.team-section', ['limit' => 4])
@endsection
