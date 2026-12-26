<!doctype html>
<html lang="en">
<body style="font-family: Arial, sans-serif; color: #0F172B; line-height: 1.6;">
    <h2>Booking Cancelled (#{{ $booking->id }})</h2>
    <p>The following booking was cancelled by the customer:</p>
    <ul>
        <li><strong>Customer:</strong> {{ $booking->customer_name }} ({{ $booking->customer_email }})</li>
        <li><strong>Room:</strong> {{ $booking->room_name }}</li>
        <li><strong>Check-in:</strong> {{ $booking->check_in->format('Y-m-d') }}</li>
        <li><strong>Check-out:</strong> {{ $booking->check_out->format('Y-m-d') }}</li>
        <li><strong>Status:</strong> {{ $booking->status->label() }}</li>
    </ul>
    <p>View details in the <a href="{{ route('backend.bookings.index') }}">Backend Bookings Dashboard</a>.</p>
</body>
</html>
