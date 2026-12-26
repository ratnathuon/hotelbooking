<!doctype html>
<html lang="en">
<body style="font-family: Arial, sans-serif; color: #0F172B; line-height: 1.6;">
    <h2>Booking Confirmation (#{{ $booking->id }})</h2>
    <p>Hello {{ $booking->customer_name }},</p>
    <p>Your booking has been received and saved. Here are your reservation details:</p>
    <ul>
        <li><strong>Room:</strong> {{ $booking->room_name }}</li>
        @if ($booking->room)
            <li><strong>Room Number:</strong> {{ $booking->room->title }} ({{ $booking->room->floor }})</li>
        @endif
        <li><strong>Check-in:</strong> {{ $booking->check_in->format('Y-m-d') }}</li>
        <li><strong>Check-out:</strong> {{ $booking->check_out->format('Y-m-d') }} ({{ $booking->nights }} night(s))</li>
        <li><strong>Guests:</strong> {{ $booking->adults }} Adult(s), {{ $booking->children }} Child(ren)</li>
        <li><strong>Status:</strong> {{ $booking->status->label() }}</li>
    </ul>
    @if ($booking->special_request)
        <p><strong>Special Request:</strong> {{ $booking->special_request }}</p>
    @endif
    <p>You will receive another email once the property owner approves or declines your booking.</p>
    <p>View your bookings anytime at <a href="{{ route('pages.my_bookings') }}">My Bookings</a>.</p>
</body>
</html>
