<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Carbon;

class Booking extends Model
{
    use HasFactory;

    protected $fillable = [
        'booking_code',
        'room_id',
        'customer_name',
        'phone',
        'booking_date',
        'start_time',
        'duration_hours',
        'total_price',
        'status',
        'notes',
    ];

    protected $casts = [
        'booking_date' => 'date',
    ];

    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class);
    }

    public function instruments(): BelongsToMany
    {
        return $this->belongsToMany(Instrument::class, 'booking_instrument')
            ->withPivot(['quantity', 'rate_per_hour'])
            ->withTimestamps();
    }

    public function getEndTimeAttribute(): string
    {
        try {
            return Carbon::createFromFormat('H:i', substr($this->start_time, 0, 5))
                ->addHours((int) $this->duration_hours)
                ->format('H:i');
        } catch (\Throwable) {
            return $this->start_time;
        }
    }

    public function getRoomSubtotalAttribute(): int
    {
        return (int) ($this->room?->hourly_rate ?? 0) * (int) $this->duration_hours;
    }

    public function getInstrumentsSubtotalAttribute(): int
    {
        return (int) $this->instruments->sum(
            fn (Instrument $instrument): int => (int) $instrument->pivot->rate_per_hour
                * (int) $instrument->pivot->quantity
                * (int) $this->duration_hours
        );
    }
}