<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable(['user_id', 'thumbnail', 'price', 'name', 'star', 'accessories', 'description'])]
class RoomType extends Model
{
    use SoftDeletes;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'accessories' => 'json:unicode',
        ];
    }

    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function rooms(): HasMany
    {
        return $this->hasMany(Room::class);
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    /**
     * Determine whether the stored thumbnail points to an uploaded public-disk file.
     */
    public function isUploadedThumbnail(): bool
    {
        return $this->thumbnail !== ''
            && ! str_starts_with($this->thumbnail, 'http://')
            && ! str_starts_with($this->thumbnail, 'https://')
            && ! str_starts_with($this->thumbnail, 'theme/');
    }

    /**
     * Resolve the public URL/path for rendering this room type's thumbnail.
     */
    public function thumbnailUrl(): string
    {
        if (str_starts_with($this->thumbnail, 'http://') || str_starts_with($this->thumbnail, 'https://')) {
            return $this->thumbnail;
        }

        if (str_starts_with($this->thumbnail, 'theme/')) {
            return asset($this->thumbnail);
        }

        return asset('storage/'.ltrim($this->thumbnail, '/'));
    }
}
