<?php

use App\Http\Controllers\Backend\BookingController as BackendBookingController;
use App\Http\Controllers\Backend\RoomTypeController;
use App\Http\Controllers\Backend\SentEmailController;
use App\Http\Controllers\Backend\ServiceController;
use App\Http\Controllers\Backend\UserController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\RoomController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

// Pages
Route::get(
    '/',
    [
        PageController::class,
        'home',
    ]
)->name('pages.home');

Route::get('/about', [PageController::class, 'about'])->name('pages.about');
Route::get('/services', [PageController::class, 'services'])->name('pages.services');
Route::get('/booking', [PageController::class, 'booking'])->name('pages.booking');
Route::post('/booking', [PageController::class, 'book'])->middleware('auth')->name('pages.booking_store');
Route::get('/my-bookings', [PageController::class, 'myBookings'])->middleware('auth')->name('pages.my_bookings');
Route::patch('/my-bookings/{booking}/cancel', [PageController::class, 'cancelBooking'])->middleware('auth')->name('pages.my_bookings.cancel');
Route::get('/team', [PageController::class, 'team'])->name('pages.team');
Route::get('/testimonial', [PageController::class, 'testimonial'])->name('pages.testimonial');
Route::get('/contact', [PageController::class, 'contactForm'])->name('pages.contact_form');
Route::post('/contact', [PageController::class, 'contact'])->name('pages.contact');
Route::get('/thank-you', [PageController::class, 'thankYou'])->name('pages.thank_you');

// Room page
Route::get('/rooms', [RoomController::class, 'index'])->name('pages.room_index');

// Category route
Route::get('/categories', [CategoryController::class, 'index']);

// Backend Routes

Route::group([
    'middleware' => ['auth', 'role:admin,owner'],
], function () {
    Route::resource('backend/services', ServiceController::class);
    Route::resource('backend/room-types', RoomTypeController::class);
    Route::resource('backend/rooms', App\Http\Controllers\Backend\RoomController::class);
    Route::get('backend/bookings', [BackendBookingController::class, 'index'])->name('backend.bookings.index');
    Route::patch('backend/bookings/{booking}/approve', [BackendBookingController::class, 'approve'])->name('backend.bookings.approve');
    Route::patch('backend/bookings/{booking}/decline', [BackendBookingController::class, 'decline'])->name('backend.bookings.decline');
    Route::get('backend/bookings/{booking}/decision/{status}', [BackendBookingController::class, 'emailAction'])
        ->middleware('signed')
        ->name('backend.bookings.email_action');
    Route::get('backend/emails', [SentEmailController::class, 'index'])->name('backend.emails.index');
    Route::get('backend/emails/{sentEmail}/preview', [SentEmailController::class, 'preview'])->name('backend.emails.preview');
    Route::delete('backend/emails', [SentEmailController::class, 'clear'])->name('backend.emails.clear');
});

Route::group([
    'middleware' => ['auth', 'role:admin'],
], function () {
    Route::get('backend/users', [UserController::class, 'index'])->name('users.index');
    Route::patch('backend/users/{user}/role', [UserController::class, 'updateRole'])->name('users.update_role');
});
