<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'name',
    'slug',
    'type',
    'category',
    'location',
    'capacity',
    'description',
    'image',
    'is_active',
    'terms',
])]
class Facility extends Model
{
    use HasFactory;

    public const TYPE_ROOM = 'room';

    public const TYPE_EQUIPMENT = 'equipment';

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'capacity' => 'integer',
        ];
    }

    /**
     * Facility bookings relationship.
     */
    public function bookings(): HasMany
    {
        return $this->hasMany(FacilityBooking::class);
    }

    /**
     * Approved bookings relationship.
     */
    public function approvedBookings(): HasMany
    {
        return $this->hasMany(FacilityBooking::class)->where('status', FacilityBooking::STATUS_APPROVED);
    }

    /**
     * Check if facility is a room/space.
     */
    public function isRoom(): bool
    {
        return $this->type === self::TYPE_ROOM;
    }

    /**
     * Check if facility is an equipment/tool.
     */
    public function isEquipment(): bool
    {
        return $this->type === self::TYPE_EQUIPMENT;
    }

    /**
     * Check if there is an existing overlapping approved booking.
     */
    public function hasConflict(Carbon|string $start, Carbon|string $end, ?int $excludeBookingId = null): bool
    {
        $start = Carbon::parse($start);
        $end = Carbon::parse($end);

        $query = $this->bookings()
            ->whereIn('status', [FacilityBooking::STATUS_APPROVED, FacilityBooking::STATUS_PENDING])
            ->where(function ($q) use ($start, $end) {
                $q->where('start_time', '<', $end)
                    ->where('end_time', '>', $start);
            });

        if ($excludeBookingId) {
            $query->where('id', '!=', $excludeBookingId);
        }

        return $query->exists();
    }
}
