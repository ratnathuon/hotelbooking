@extends('layouts.app')

@section('header')
    @include('partials.page-header', [
        'title' => 'Thank You',
        'breadcrumb' => 'Thank You',
        'parentLabel' => 'Contact',
        'parentRoute' => route('pages.contact_form'),
    ])
@endsection

@section('content')
<!-- Thank You Start -->
<div class="container-xxl py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8 text-center wow fadeInUp" data-wow-delay="0.1s">
                <div class="bg-light rounded p-5 shadow-sm">
                    <i class="fa fa-check-circle fa-4x text-primary mb-4"></i>
                    <h6 class="section-title text-center text-primary text-uppercase">Submitted</h6>
                    <h1 class="mb-3">Thank You!</h1>
                    <p class="mb-4">{{ session('status', 'We have received your submission and will get back to you soon.') }}</p>
                    <a href="{{ route('pages.home') }}" class="btn btn-primary py-3 px-4 me-2">Back to Home</a>
                    @auth
                        <a href="{{ route('pages.my_bookings') }}" class="btn btn-outline-primary py-3 px-4 me-2">My Bookings</a>
                    @endauth
                    <a href="{{ route('pages.room_index') }}" class="btn btn-dark py-3 px-4">Explore Rooms</a>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Thank You End -->
@endsection
