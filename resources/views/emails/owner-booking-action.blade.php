<!doctype html>
<html lang="en">
<body style="font-family: Arial, sans-serif; color: #0F172B; line-height: 1.6;">
    <h2>New Booking Request (#{{ $booking->id }})</h2>
    <p>A customer has submitted a booking and is awaiting your action:</p>
    <ul>
        <li><strong>Customer:</strong> {{ $booking->customer_name }} ({{ $booking->customer_email }})</li>
        <li><strong>Room:</strong> {{ $booking->room_name }}</li>
        @if ($booking->room)
            <li><strong>Assigned Room:</strong> {{ $booking->room->title }} ({{ $booking->room->floor }})</li>
        @endif
        <li><strong>Check-in:</strong> {{ $booking->check_in->format('Y-m-d') }}</li>
        <li><strong>Check-out:</strong> {{ $booking->check_out->format('Y-m-d') }} ({{ $booking->nights }} night(s))</li>
        <li><strong>Guests:</strong> {{ $booking->adults }} Adult(s), {{ $booking->children }} Child(ren)</li>
    </ul>
    @if ($booking->special_request)
        <p><strong>Special Request:</strong> {{ $booking->special_request }}</p>
    @endif
    <p><strong>Take Action:</strong></p>
    <p>
        <a href="{{ $approveUrl }}" style="display:inline-block;padding:10px 18px;background:#198754;color:#fff;text-decoration:none;border-radius:4px;margin-right:8px;">Approve Booking</a>
        <a href="{{ $declineUrl }}" style="display:inline-block;padding:10px 18px;background:#dc3545;color:#fff;text-decoration:none;border-radius:4px;">Decline Booking</a>
    </p>
    <p>Or manage all bookings in the <a href="{{ route('backend.bookings.index') }}">Backend Bookings Dashboard</a>.</p>
</body>
</html>
