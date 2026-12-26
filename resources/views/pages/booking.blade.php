@extends('layouts.app')

@section('header')
    @include('partials.page-header', [
        'title' => 'Booking',
        'breadcrumb' => 'Booking',
        'parentLabel' => 'Pages',
        'parentRoute' => route('pages.booking'),
    ])
@endsection

@section('content')
<!-- Booking Start -->
<div class="container-xxl py-5">
    <div class="container">
        <div class="text-center wow fadeInUp" data-wow-delay="0.1s">
            <h6 class="section-title text-center text-primary text-uppercase">Room Booking</h6>
            <h1 class="mb-5">Book A <span class="text-primary text-uppercase">Luxury Room</span></h1>
        </div>
        <div class="row g-5">
            <div class="col-lg-6">
                <div class="row g-3">
                    <div class="col-6 text-end">
                        <img class="img-fluid rounded w-75 wow zoomIn" data-wow-delay="0.1s" src="{{ asset('theme/img/about-1.jpg') }}" style="margin-top: 25%;" alt="Hotel view">
                    </div>
                    <div class="col-6 text-start">
                        <img class="img-fluid rounded w-100 wow zoomIn" data-wow-delay="0.3s" src="{{ asset('theme/img/about-2.jpg') }}" alt="Hotel interior">
                    </div>
                    <div class="col-6 text-end">
                        <img class="img-fluid rounded w-50 wow zoomIn" data-wow-delay="0.5s" src="{{ asset('theme/img/about-3.jpg') }}" alt="Poolside">
                    </div>
                    <div class="col-6 text-start">
                        <img class="img-fluid rounded w-75 wow zoomIn" data-wow-delay="0.7s" src="{{ asset('theme/img/about-4.jpg') }}" alt="Luxury room">
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="wow fadeInUp" data-wow-delay="0.2s">
                    @guest
                        <div class="alert alert-warning mb-4">
                            <strong>Sign in required:</strong> Please <a href="{{ route('login') }}" class="alert-link">Login</a> or <a href="{{ route('register') }}" class="alert-link">Register</a> to submit a room booking.
                        </div>
                    @endguest

                    @if ($errors->any())
                        <div class="alert alert-danger mb-4">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('pages.booking_store') }}">
                        @csrf
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="text" name="name" value="{{ old('name', auth()->user()?->name) }}" class="form-control @error('name') is-invalid @enderror" id="name" placeholder="Your Name" required>
                                    <label for="name">Your Name</label>
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="email" name="email" value="{{ old('email', auth()->user()?->email) }}" class="form-control @error('email') is-invalid @enderror" id="email" placeholder="Your Email" required>
                                    <label for="email">Your Email</label>
                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="date" name="checkin" value="{{ old('checkin', request('checkin', now()->toDateString())) }}" class="form-control @error('checkin') is-invalid @enderror" id="checkin" required>
                                    <label for="checkin">Check In</label>
                                    @error('checkin')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="date" name="checkout" value="{{ old('checkout', request('checkout', now()->addDay()->toDateString())) }}" class="form-control @error('checkout') is-invalid @enderror" id="checkout" required>
                                    <label for="checkout">Check Out</label>
                                    @error('checkout')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <select name="adults" class="form-select @error('adults') is-invalid @enderror" id="select1">
                                        @foreach (['1' => 'Adult 1', '2' => 'Adult 2', '3' => 'Adult 3'] as $val => $label)
                                            <option value="{{ $val }}" @selected(old('adults', request('adults', '1')) == $val)>{{ $label }}</option>
                                        @endforeach
                                    </select>
                                    <label for="select1">Select Adult</label>
                                    @error('adults')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <select name="children" class="form-select @error('children') is-invalid @enderror" id="select2">
                                        @foreach (['0' => 'No Child', '1' => 'Child 1', '2' => 'Child 2', '3' => 'Child 3'] as $val => $label)
                                            <option value="{{ $val }}" @selected(old('children', request('children', '0')) == $val)>{{ $label }}</option>
                                        @endforeach
                                    </select>
                                    <label for="select2">Select Child</label>
                                    @error('children')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-floating">
                                    @php
                                        $roomOptions = ($roomTypes ?? collect())->isNotEmpty()
                                            ? $roomTypes->pluck('name')->all()
                                            : ['Junior Suite', 'Executive Suite', 'Super Deluxe'];
                                    @endphp
                                    <select name="room" class="form-select @error('room') is-invalid @enderror" id="select3">
                                        @foreach ($roomOptions as $roomOption)
                                            <option value="{{ $roomOption }}" @selected(old('room', request('room')) == $roomOption)>{{ $roomOption }}</option>
                                        @endforeach
                                    </select>
                                    <label for="select3">Select A Room</label>
                                    @error('room')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-floating">
                                    <textarea name="message" class="form-control @error('message') is-invalid @enderror" placeholder="Special Request" id="message" style="height: 100px">{{ old('message') }}</textarea>
                                    <label for="message">Special Request</label>
                                    @error('message')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-12">
                                @auth
                                    <button class="btn btn-primary w-100 py-3" type="submit">Book Now</button>
                                @else
                                    <a href="{{ route('login') }}" class="btn btn-primary w-100 py-3">Login to Book Now</a>
                                @endauth
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Booking End -->
@endsection
