<?php

use App\Models\RoomType;
use App\Models\Service;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;

uses(RefreshDatabase::class);

test('all public pages render successfully', function (string $uri, string $expectedText) {
    $this->get($uri)
        ->assertOk()
        ->assertSee($expectedText);
})->with([
    'home' => ['/', 'Discover A Brand Luxurious Hotel'],
    'about' => ['/about', 'About Us'],
    'services' => ['/services', 'Our Services'],
    'rooms' => ['/rooms', 'Our Rooms'],
    'booking' => ['/booking', 'Book A'],
    'team' => ['/team', 'Our Team'],
    'testimonial' => ['/testimonial', 'Testimonial'],
    'contact' => ['/contact', 'For Any Query'],
    'thank-you' => ['/thank-you', 'Thank You!'],
]);

test('services page displays services from the database', function () {
    Service::create([
        'icon' => 'fa fa-spa fa-2x text-primary',
        'title' => 'Luxury Wellness Spa',
        'description' => 'Full body massage and thermal bath.',
    ]);

    $this->get(route('pages.services'))
        ->assertOk()
        ->assertSee('Luxury Wellness Spa')
        ->assertSee('Full body massage and thermal bath.');
});

test('rooms page displays room types from the database', function () {
    RoomType::create([
        'thumbnail' => 'theme/img/room-1.jpg',
        'price' => 299,
        'name' => 'Ocean View Villa',
        'star' => 5,
        'accessories' => ['Bed' => '2 King', 'Wifi' => 'Free'],
        'description' => 'Private terrace overlooking the sea.',
    ]);

    $this->get(route('pages.room_index'))
        ->assertOk()
        ->assertSee('Ocean View Villa')
        ->assertSee('$299/Night');
});

test('contact form validates and redirects to thank you page', function () {
    $this->post(route('pages.contact'), [])
        ->assertSessionHasErrors(['name', 'email', 'subject', 'message']);

    $this->post(route('pages.contact'), [
        'name' => 'Jane Doe',
        'email' => 'jane@example.com',
        'subject' => 'Room Inquiry',
        'message' => 'Do you have airport pickup?',
    ])->assertRedirect(route('pages.thank_you'));
});

test('booking form validates and redirects to thank you page for authenticated user', function () {
    Mail::fake();
    $user = User::factory()->create();

    $this->actingAs($user)
        ->post(route('pages.booking_store'), [])
        ->assertSessionHasErrors(['name', 'email', 'checkin', 'checkout', 'adults', 'room']);

    $this->actingAs($user)
        ->post(route('pages.booking_store'), [
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'checkin' => '2026-12-10',
            'checkout' => '2026-12-12',
            'adults' => '2',
            'children' => '1',
            'room' => 'Junior Suite',
            'message' => 'High floor please.',
        ])->assertRedirect(route('pages.thank_you'));
});
