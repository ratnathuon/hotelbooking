<!doctype html>
<html lang="en">
<body style="font-family: Arial, sans-serif; color: #0F172B; line-height: 1.6;">
    <h2>Booking {{ $booking->status->label() }} (#{{ $booking->id }})</h2>
    <p>Hello {{ $booking->customer_name }},</p>
    <p>Your booking for <strong>{{ $booking->room_name }}</strong> ({{ $booking->check_in->format('Y-m-d') }} to {{ $booking->check_out->format('Y-m-d') }}) has been <strong>{{ $booking->status->label() }}</strong>.</p>
    <p>You can review your booking status on <a href="{{ route('pages.my_bookings') }}">My Bookings</a>.</p>
</body>
</html>
