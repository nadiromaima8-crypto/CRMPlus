<?php

namespace App\Models;

use App\Enums\ClientStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Client extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'first_name',
        'last_name',
        'phone',
        'email',
        'address',
        'latitude',
        'longitude',
        'notes',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'status' => ClientStatus::class,
            'latitude' => 'decimal:7',
            'longitude' => 'decimal:7',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function deals(): HasMany
    {
        return $this->hasMany(Deal::class);
    }

    public function relatedNotes(): HasMany
    {
        return $this->hasMany(Note::class);
    }

    public function communications(): HasMany
    {
        return $this->hasMany(Communication::class);
    }

    public function hasCoordinates(): bool
    {
        if ($this->address && ($this->latitude === null || $this->longitude === null)) {
            try {
                $geocodingService = app(\App\Services\GeocodingService::class);
                $coordinates = $geocodingService->geocode($this->address);
                if ($coordinates['latitude'] !== null && $coordinates['longitude'] !== null) {
                    $this->latitude = $coordinates['latitude'];
                    $this->longitude = $coordinates['longitude'];
                    $this->saveQuietly();
                }
            } catch (\Throwable) {
                // Ignore
            }
        }

        return $this->latitude !== null && $this->longitude !== null;
    }

    public function fullName(): string
    {
        return trim("{$this->first_name} {$this->last_name}");
    }
}
