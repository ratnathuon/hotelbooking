<?php

use App\Enums\BookingStatus;
use App\Mail\BookingCancelledNoticeMail;
use App\Mail\CustomerBookingConfirmationMail;
use App\Mail\CustomerBookingStatusMail;
use App\Mail\OwnerBookingActionMail;
use App\Models\Booking;
use App\Models\Room;
use App\Models\RoomType;
use App\Models\SentEmail;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

test('guest cannot submit a booking and is redirected to login', function () {
    $this->post(route('pages.booking_store'), [
        'name' => 'Guest',
        'email' => 'guest@example.com',
        'checkin' => '2026-12-27',
        'checkout' => '2026-12-29',
        'adults' => 2,
        'room' => 'Junior Suite',
    ])->assertRedirect(route('login'));

    expect(Booking::count())->toBe(0);
});

test('successful booking saves record with duration and emails customer, property owner, and admin', function () {
    Mail::fake();

    $admin = User::factory()->admin()->create(['email' => 'admin@hotel.test']);
    $owner = User::factory()->owner()->create(['email' => 'owner@hotel.test']);
    $customer = User::factory()->create(['email' => 'customer@hotel.test']);

    $roomType = RoomType::create([
        'user_id' => $owner->id,
        'thumbnail' => 'theme/img/room-1.jpg',
        'price' => 120,
        'name' => 'Junior Suite',
        'star' => 5,
        'accessories' => ['Bed' => '2 Bed'],
        'description' => 'Suite description.',
    ]);

    $room = Room::create([
        'room_type_id' => $roomType->id,
        'title' => 'Room 101',
        'floor' => '1st Floor',
    ]);

    $this->actingAs($customer)
        ->post(route('pages.booking_store'), [
            'name' => 'Alice Customer',
            'email' => 'customer@hotel.test',
            'checkin' => '2026-12-28',
            'checkout' => '2026-12-31',
            'adults' => 2,
            'children' => 1,
            'room' => 'Junior Suite',
            'message' => 'Late check-in',
        ])
        ->assertRedirect(route('pages.thank_you'));

    $booking = Booking::firstOrFail();

    expect($booking->user_id)->toBe($customer->id)
        ->and($booking->room_type_id)->toBe($roomType->id)
        ->and($booking->room_id)->toBe($room->id)
        ->and($booking->nights)->toBe(3)
        ->and($booking->status)->toBe(BookingStatus::Pending)
        ->and($booking->success_booking_duration)->toBeGreaterThan(0);

    Mail::assertSent(CustomerBookingConfirmationMail::class, fn ($mail) => $mail->hasTo('customer@hotel.test'));
    Mail::assertSent(OwnerBookingActionMail::class, fn ($mail) => $mail->hasTo($owner->email));
    Mail::assertSent(OwnerBookingActionMail::class, fn ($mail) => $mail->hasTo($admin->email));
});

test('property owner can approve a booking and notify the customer by email', function () {
    Mail::fake();

    $owner = User::factory()->owner()->create();
    $customer = User::factory()->create(['email' => 'guest@hotel.test']);
    $roomType = RoomType::create([
        'user_id' => $owner->id,
        'thumbnail' => 'theme/img/room-1.jpg',
        'price' => 120,
        'name' => 'Junior Suite',
        'star' => 5,
        'accessories' => [],
        'description' => 'Suite',
    ]);

    $booking = Booking::create([
        'user_id' => $customer->id,
        'room_type_id' => $roomType->id,
        'room_name' => 'Junior Suite',
        'customer_name' => 'Guest',
        'customer_email' => 'guest@hotel.test',
        'check_in' => '2026-12-28',
        'check_out' => '2026-12-30',
        'adults' => 2,
        'children' => 0,
        'nights' => 2,
        'status' => BookingStatus::Pending,
        'success_booking_duration' => 15,
    ]);

    $this->actingAs($owner)
        ->patch(route('backend.bookings.approve', $booking))
        ->assertRedirect(route('backend.bookings.index'));

    expect($booking->fresh()->status)->toBe(BookingStatus::Approved);

    Mail::assertSent(CustomerBookingStatusMail::class, function ($mail) {
        return $mail->hasTo('guest@hotel.test') && $mail->booking->status === BookingStatus::Approved;
    });
});

test('property owner can decline a booking via signed email action and notify customer', function () {
    Mail::fake();

    $owner = User::factory()->owner()->create();
    $customer = User::factory()->create(['email' => 'guest@hotel.test']);
    $booking = Booking::create([
        'user_id' => $customer->id,
        'room_name' => 'Executive Suite',
        'customer_name' => 'Guest',
        'customer_email' => 'guest@hotel.test',
        'check_in' => '2026-12-28',
        'check_out' => '2026-12-30',
        'adults' => 1,
        'children' => 0,
        'nights' => 2,
        'status' => BookingStatus::Pending,
        'success_booking_duration' => 12,
    ]);

    $mailable = new OwnerBookingActionMail($booking);

    $this->actingAs($owner)
        ->get($mailable->declineUrl)
        ->assertRedirect(route('backend.bookings.index'));

    expect($booking->fresh()->status)->toBe(BookingStatus::Declined);

    Mail::assertSent(CustomerBookingStatusMail::class, function ($mail) {
        return $mail->hasTo('guest@hotel.test') && $mail->booking->status === BookingStatus::Declined;
    });
});

test('customer cancelling booking notifies both property owner and admin', function () {
    Mail::fake();

    $admin = User::factory()->admin()->create(['email' => 'admin@hotel.test']);
    $owner = User::factory()->owner()->create(['email' => 'owner@hotel.test']);
    $customer = User::factory()->create(['email' => 'customer@hotel.test']);

    $roomType = RoomType::create([
        'user_id' => $owner->id,
        'thumbnail' => 'theme/img/room-2.jpg',
        'price' => 150,
        'name' => 'Executive Suite',
        'star' => 5,
        'accessories' => [],
        'description' => 'Suite',
    ]);

    $booking = Booking::create([
        'user_id' => $customer->id,
        'room_type_id' => $roomType->id,
        'room_name' => 'Executive Suite',
        'customer_name' => 'Customer',
        'customer_email' => 'customer@hotel.test',
        'check_in' => '2026-12-28',
        'check_out' => '2026-12-30',
        'adults' => 2,
        'children' => 0,
        'nights' => 2,
        'status' => BookingStatus::Pending,
        'success_booking_duration' => 10,
    ]);

    $this->actingAs($customer)
        ->patch(route('pages.my_bookings.cancel', $booking))
        ->assertRedirect(route('pages.my_bookings'));

    expect($booking->fresh()->status)->toBe(BookingStatus::Cancelled);

    Mail::assertSent(BookingCancelledNoticeMail::class, fn ($mail) => $mail->hasTo($owner->email));
    Mail::assertSent(BookingCancelledNoticeMail::class, fn ($mail) => $mail->hasTo($admin->email));
});

test('owner and admin can manage rooms while standard user receives forbidden', function () {
    $user = User::factory()->create();
    $owner = User::factory()->owner()->create();
    $roomType = RoomType::create([
        'user_id' => $owner->id,
        'thumbnail' => 'theme/img/room-1.jpg',
        'price' => 100,
        'name' => 'Junior Suite',
        'star' => 5,
        'accessories' => [],
        'description' => 'Suite',
    ]);

    $this->actingAs($user)->get(route('rooms.index'))->assertForbidden();
    $this->actingAs($user)->get(route('backend.bookings.index'))->assertForbidden();

    $this->actingAs($owner)
        ->post(route('rooms.store'), [
            'room_type_id' => $roomType->id,
            'title' => 'Room 404',
            'floor' => '4th Floor',
        ])
        ->assertRedirect(route('rooms.index'));

    expect(Room::where('title', 'Room 404')->exists())->toBeTrue();
});

test('owner can upload and replace a picture when creating and updating a room type', function () {
    Storage::fake('public');

    $owner = User::factory()->owner()->create();
    $firstImage = UploadedFile::fake()->create('suite-1.jpg', 100, 'image/jpeg');

    $this->actingAs($owner)
        ->post(route('room-types.store'), [
            'name' => 'Garden Suite',
            'price' => 190,
            'star' => 5,
            'thumbnail' => '',
            'thumbnail_file' => $firstImage,
            'accessories' => 'Bed:1 King, Wifi:Free',
            'description' => 'Overlooks the courtyard garden.',
        ])
        ->assertRedirect(route('room-types.index'));

    $roomType = RoomType::where('name', 'Garden Suite')->firstOrFail();

    expect($roomType->isUploadedThumbnail())->toBeTrue();
    Storage::disk('public')->assertExists($roomType->thumbnail);

    $oldPath = $roomType->thumbnail;
    $secondImage = UploadedFile::fake()->create('suite-2.png', 120, 'image/png');

    $this->actingAs($owner)
        ->patch(route('room-types.update', $roomType), [
            'name' => 'Garden Suite',
            'price' => 210,
            'star' => 5,
            'thumbnail' => $oldPath,
            'thumbnail_file' => $secondImage,
            'accessories' => 'Bed:1 King, Wifi:Free',
            'description' => 'Updated description.',
        ])
        ->assertRedirect(route('room-types.index'));

    $roomType->refresh();

    expect($roomType->thumbnail)->not->toBe($oldPath);
    Storage::disk('public')->assertMissing($oldPath);
    Storage::disk('public')->assertExists($roomType->thumbnail);

    $this->get(route('pages.room_index'))
        ->assertOk()
        ->assertSee($roomType->thumbnailUrl(), false);
});

test('sent emails are recorded and rendered in the backend email preview ui', function () {
    $admin = User::factory()->admin()->create(['email' => 'admin@hotel.test']);
    $owner = User::factory()->owner()->create(['email' => 'owner@hotel.test']);
    $customer = User::factory()->create(['email' => 'customer@hotel.test']);

    RoomType::create([
        'user_id' => $owner->id,
        'thumbnail' => 'theme/img/room-1.jpg',
        'price' => 120,
        'name' => 'Junior Suite',
        'star' => 5,
        'accessories' => ['Bed' => '2 Bed'],
        'description' => 'Suite description.',
    ]);

    $this->actingAs($customer)
        ->post(route('pages.booking_store'), [
            'name' => 'Alice Customer',
            'email' => 'customer@hotel.test',
            'checkin' => '2026-12-28',
            'checkout' => '2026-12-30',
            'adults' => 2,
            'children' => 0,
            'room' => 'Junior Suite',
        ])
        ->assertRedirect(route('pages.thank_you'));

    expect(SentEmail::count())->toBe(3);

    $this->actingAs($customer)
        ->get(route('backend.emails.index'))
        ->assertForbidden();

    $ownerEmail = SentEmail::where('to', 'owner@hotel.test')->firstOrFail();

    $this->actingAs($owner)
        ->get(route('backend.emails.index'))
        ->assertOk()
        ->assertSee($ownerEmail->subject);

    $this->actingAs($owner)
        ->get(route('backend.emails.preview', $ownerEmail))
        ->assertOk()
        ->assertSee('Approve Booking')
        ->assertSee('Decline Booking');
});
