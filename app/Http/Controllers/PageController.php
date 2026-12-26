<?php

namespace App\Http\Controllers;

use App\Enums\BookingStatus;
use App\Enums\UserRole;
use App\Mail\BookingCancelledNoticeMail;
use App\Mail\CustomerBookingConfirmationMail;
use App\Mail\OwnerBookingActionMail;
use App\Models\Booking;
use App\Models\Room;
use App\Models\RoomType;
use App\Models\Service;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class PageController extends Controller
{
    public function home(): View
    {
        return view('pages.home', [
            'roomTypes' => Schema::hasTable('room_types') ? RoomType::take(3)->get() : collect(),
            'services' => Schema::hasTable('services') ? Service::take(6)->get() : collect(),
        ]);
    }

    public function about(): View
    {
        return view('pages.about');
    }

    public function services(): View
    {
        $services = Service::get();

        return view('pages.services', [
            'services' => $services,
        ]);
    }

    public function booking(): View
    {
        return view('pages.booking', [
            'roomTypes' => RoomType::with('rooms')->get(),
        ]);
    }

    public function book(Request $request): RedirectResponse
    {
        $startedAt = microtime(true);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'checkin' => ['required', 'date'],
            'checkout' => ['required', 'date', 'after:checkin'],
            'adults' => ['required', 'integer', 'min:1', 'max:10'],
            'children' => ['nullable', 'integer', 'min:0', 'max:10'],
            'room' => ['required', 'string', 'max:255'],
            'message' => ['nullable', 'string', 'max:2000'],
        ]);

        $checkIn = Carbon::parse($validated['checkin'])->startOfDay();
        $checkOut = Carbon::parse($validated['checkout'])->startOfDay();
        $nights = max(1, (int) $checkIn->diffInDays($checkOut));

        $roomType = RoomType::with('owner')->where('name', $validated['room'])->first();
        $room = $roomType ? Room::where('room_type_id', $roomType->id)->first() : null;

        $booking = Booking::create([
            'user_id' => $request->user()->id,
            'room_type_id' => $roomType?->id,
            'room_id' => $room?->id,
            'room_name' => $roomType?->name ?? $validated['room'],
            'customer_name' => $validated['name'],
            'customer_email' => $validated['email'],
            'check_in' => $checkIn->toDateString(),
            'check_out' => $checkOut->toDateString(),
            'adults' => (int) $validated['adults'],
            'children' => (int) ($validated['children'] ?? 0),
            'nights' => $nights,
            'special_request' => $validated['message'] ?? null,
            'status' => BookingStatus::Pending,
            'success_booking_duration' => max(1, (int) round((microtime(true) - $startedAt) * 1000)),
        ]);

        Mail::to($booking->customer_email)->send(new CustomerBookingConfirmationMail($booking));

        $this->notifyOwnersAndAdmins($booking, OwnerBookingActionMail::class);

        return redirect(route('pages.thank_you'))
            ->with('status', "Booking #{$booking->id} confirmed! A confirmation email was sent to {$booking->customer_email}, and the property owner and admin were notified.")
            ->with('booking_id', $booking->id);
    }

    public function myBookings(Request $request): View
    {
        return view('pages.my_bookings', [
            'bookings' => $request->user()->bookings()->with(['roomType', 'room'])->latest()->get(),
        ]);
    }

    public function cancelBooking(Request $request, Booking $booking): RedirectResponse
    {
        $user = $request->user();

        if ($booking->user_id !== $user->id && ! $user->canAccessBackend()) {
            abort(403);
        }

        if (! $booking->canBeCancelled()) {
            return redirect()
                ->route('pages.my_bookings')
                ->withErrors(['booking' => "Booking #{$booking->id} cannot be cancelled from {$booking->status->label()} status."]);
        }

        $booking->update([
            'status' => BookingStatus::Cancelled,
            'status_updated_at' => now(),
        ]);

        $this->notifyOwnersAndAdmins($booking, BookingCancelledNoticeMail::class);

        return redirect()
            ->route('pages.my_bookings')
            ->with('status', "Booking #{$booking->id} has been cancelled. Property owner and admin have been notified.");
    }

    public function team(): View
    {
        return view('pages.team');
    }

    public function testimonial(): View
    {
        return view('pages.testimonial');
    }

    // Show contact form to user
    public function contactForm(): View
    {
        return view('pages.contact_form');
    }

    // Accept contact form submission
    public function contact(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'subject' => ['required', 'string', 'max:255'],
            'message' => ['required', 'string', 'max:2000'],
        ]);

        return redirect(route('pages.thank_you'))
            ->with('status', 'Thank you for contacting us! Your message has been received.');
    }

    public function thankYou(): View
    {
        return view('pages.thank_you');
    }

    /**
     * Send a booking notification mailable to the property owner(s) and all admins.
     *
     * @param  class-string<OwnerBookingActionMail|BookingCancelledNoticeMail>  $mailableClass
     */
    private function notifyOwnersAndAdmins(Booking $booking, string $mailableClass): void
    {
        $ownerEmails = $this->resolvePropertyOwnerEmails($booking);
        if ($ownerEmails !== []) {
            Mail::to($ownerEmails)->send(new $mailableClass($booking));
        }

        $adminEmails = User::where('role', UserRole::Admin)->pluck('email')->all();
        if ($adminEmails !== []) {
            Mail::to($adminEmails)->send(new $mailableClass($booking));
        }
    }

    /**
     * Resolve email addresses for the property owner(s) responsible for this booking.
     *
     * @return list<string>
     */
    private function resolvePropertyOwnerEmails(Booking $booking): array
    {
        $booking->loadMissing('roomType.owner');

        if ($booking->roomType?->owner?->email) {
            return [$booking->roomType->owner->email];
        }

        return User::where('role', UserRole::Owner)->pluck('email')->all();
    }
}
