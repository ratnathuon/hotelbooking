@extends('layouts.app')

@section('header')
    @include('partials.page-header', [
        'title' => 'My Bookings',
        'breadcrumb' => 'My Bookings',
        'parentLabel' => 'Booking',
        'parentRoute' => route('pages.booking'),
    ])
@endsection

@section('content')
<div class="container-xxl py-5">
    <div class="container">
        <div class="text-center wow fadeInUp" data-wow-delay="0.1s">
            <h6 class="section-title text-center text-primary text-uppercase">Reservations</h6>
            <h1 class="mb-5">My <span class="text-primary text-uppercase">Bookings</span></h1>
        </div>

        @if (session('status'))
            <div class="alert alert-success">{{ session('status') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger">{{ $errors->first() }}</div>
        @endif

        <div class="table-responsive">
            <table class="table table-bordered align-middle">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Room</th>
                        <th>Check In</th>
                        <th>Check Out</th>
                        <th>Nights</th>
                        <th>Guests</th>
                        <th>Status</th>
                        <th>Recorded Duration</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($bookings as $booking)
                        <tr>
                            <td>{{ $booking->id }}</td>
                            <td>
                                <strong>{{ $booking->room_name }}</strong>
                                @if ($booking->room)
                                    <br><small class="text-muted">{{ $booking->room->title }} ({{ $booking->room->floor }})</small>
                                @endif
                            </td>
                            <td>{{ $booking->check_in->format('Y-m-d') }}</td>
                            <td>{{ $booking->check_out->format('Y-m-d') }}</td>
                            <td>{{ $booking->nights }}</td>
                            <td>{{ $booking->adults }} Adult(s), {{ $booking->children }} Child(ren)</td>
                            <td>
                                <span class="badge {{ $booking->status->badgeClass() }}">{{ $booking->status->label() }}</span>
                            </td>
                            <td>
                                {{ $booking->success_booking_duration ? $booking->success_booking_duration . ' ms' : 'N/A' }}
                            </td>
                            <td>
                                @if ($booking->canBeCancelled())
                                    <form method="POST" action="{{ route('pages.my_bookings.cancel', $booking) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">Cancel Booking</button>
                                    </form>
                                @else
                                    <span class="text-muted small">No action</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center py-4">
                                You have no bookings yet. <a href="{{ route('pages.booking') }}">Book a room now</a>.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
