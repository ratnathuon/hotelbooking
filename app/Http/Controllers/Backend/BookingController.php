<?php

namespace App\Http\Controllers\Backend;

use App\Enums\BookingStatus;
use App\Http\Controllers\Controller;
use App\Mail\CustomerBookingStatusMail;
use App\Models\Booking;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

class BookingController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $bookingsQuery = Booking::with(['user', 'roomType', 'room'])->latest();

        if ($user->isOwner() && ! $user->isAdmin()) {
            $bookingsQuery->where(function ($query) use ($user): void {
                $query->whereHas('roomType', fn ($q) => $q->where('user_id', $user->id)->orWhereNull('user_id'))
                    ->orWhereNull('room_type_id');
            });
        }

        return view('backend.bookings.index', [
            'bookings' => $bookingsQuery->get(),
        ]);
    }

    public function approve(Booking $booking): RedirectResponse
    {
        return $this->transitionStatus($booking, BookingStatus::Approved);
    }

    public function decline(Booking $booking): RedirectResponse
    {
        return $this->transitionStatus($booking, BookingStatus::Declined);
    }

    public function emailAction(Booking $booking, string $status): RedirectResponse
    {
        $targetStatus = BookingStatus::tryFrom($status);

        if (! in_array($targetStatus, [BookingStatus::Approved, BookingStatus::Declined], true)) {
            abort(404);
        }

        return $this->transitionStatus($booking, $targetStatus);
    }

    private function transitionStatus(Booking $booking, BookingStatus $newStatus): RedirectResponse
    {
        if (! $booking->isPending()) {
            return redirect()
                ->route('backend.bookings.index')
                ->withErrors(['booking' => "Booking #{$booking->id} has already been {$booking->status->label()}."]);
        }

        $booking->update([
            'status' => $newStatus,
            'status_updated_at' => now(),
        ]);

        Mail::to($booking->customer_email)->send(new CustomerBookingStatusMail($booking));

        return redirect()
            ->route('backend.bookings.index')
            ->with('status', "Booking #{$booking->id} marked as {$newStatus->label()} and customer notified by email.");
    }
}
