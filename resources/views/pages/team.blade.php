@extends('layouts.app')

@section('header')
    @include('partials.page-header', [
        'title' => 'Our Team',
        'breadcrumb' => 'Our Team',
        'parentLabel' => 'Pages',
        'parentRoute' => route('pages.team'),
    ])
@endsection

@section('content')
    @include('partials.team-section', ['limit' => 8])
@endsection
