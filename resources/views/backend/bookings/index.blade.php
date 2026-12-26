@extends('layouts.backend')

@section('content')
<div class="container-xxl py-5">
    <div class="container">
        <div class="text-center wow fadeInUp" data-wow-delay="0.1s">
            <h6 class="section-title text-center text-primary text-uppercase">Booking Management</h6>
            <h1 class="mb-5">Customer <span class="text-primary text-uppercase">Bookings</span></h1>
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
                        <th>Customer</th>
                        <th>Room</th>
                        <th>Dates</th>
                        <th>Nights</th>
                        <th>Guests</th>
                        <th>Duration</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($bookings as $booking)
                        <tr>
                            <td>{{ $booking->id }}</td>
                            <td>
                                <strong>{{ $booking->customer_name }}</strong><br>
                                <small class="text-muted">{{ $booking->customer_email }}</small>
                            </td>
                            <td>
                                {{ $booking->room_name }}
                                @if ($booking->room)
                                    <br><small class="text-muted">{{ $booking->room->title }} ({{ $booking->room->floor }})</small>
                                @endif
                            </td>
                            <td>
                                {{ $booking->check_in->format('Y-m-d') }} &rarr; {{ $booking->check_out->format('Y-m-d') }}
                            </td>
                            <td>{{ $booking->nights }}</td>
                            <td>{{ $booking->adults }}A / {{ $booking->children }}C</td>
                            <td>{{ $booking->success_booking_duration ? $booking->success_booking_duration . ' ms' : 'N/A' }}</td>
                            <td>
                                <span class="badge {{ $booking->status->badgeClass() }}">{{ $booking->status->label() }}</span>
                            </td>
                            <td>
                                @if ($booking->isPending())
                                    <div class="d-flex gap-2">
                                        <form method="POST" action="{{ route('backend.bookings.approve', $booking) }}">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn btn-sm btn-success">Approve</button>
                                        </form>
                                        <form method="POST" action="{{ route('backend.bookings.decline', $booking) }}">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn btn-sm btn-danger">Decline</button>
                                        </form>
                                    </div>
                                @else
                                    <span class="text-muted small">Finalized</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center py-4">No bookings found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
