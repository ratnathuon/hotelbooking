<?php

namespace App\Mail;

use App\Enums\BookingStatus;
use App\Models\Booking;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\URL;

class OwnerBookingActionMail extends Mailable
{
    use Queueable, SerializesModels;

    public string $approveUrl;

    public string $declineUrl;

    public function __construct(public Booking $booking)
    {
        $this->approveUrl = URL::signedRoute('backend.bookings.email_action', [
            'booking' => $booking->id,
            'status' => BookingStatus::Approved->value,
        ]);

        $this->declineUrl = URL::signedRoute('backend.bookings.email_action', [
            'booking' => $booking->id,
            'status' => BookingStatus::Declined->value,
        ]);
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: "Action Required: New Booking #{$this->booking->id} ({$this->booking->room_name})",
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.owner-booking-action',
        );
    }
}
