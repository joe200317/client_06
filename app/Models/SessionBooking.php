<?php

namespace App\Models;

use App\Enums\SessionBookingCategory;
use Database\Factories\SessionBookingFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'name',
    'email',
    'category',
    'service_id',
    'program',
    'message',
    'is_read',
])]
class SessionBooking extends Model
{
    /** @use HasFactory<SessionBookingFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return [
            'category' => SessionBookingCategory::class,
            'is_read' => 'boolean',
        ];
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }
}
