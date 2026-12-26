<?php

namespace App\Models;

use App\Enums\BookingStatus;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'user_id',
    'room_type_id',
    'room_id',
    'room_name',
    'customer_name',
    'customer_email',
    'check_in',
    'check_out',
    'adults',
    'children',
    'nights',
    'special_request',
    'status',
    'success_booking_duration',
    'status_updated_at',
])]
class Booking extends Model
{
    use HasFactory;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'check_in' => 'date',
            'check_out' => 'date',
            'status' => BookingStatus::class,
            'status_updated_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function roomType(): BelongsTo
    {
        return $this->belongsTo(RoomType::class);
    }

    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class);
    }

    /**
     * Determine whether the booking can still be approved or declined by an owner/admin.
     */
    public function isPending(): bool
    {
        return $this->status === BookingStatus::Pending;
    }

    /**
     * Determine whether the customer can still cancel this booking.
     */
    public function canBeCancelled(): bool
    {
        return in_array($this->status, [BookingStatus::Pending, BookingStatus::Approved], true);
    }
}
