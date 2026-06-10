<?php

namespace App\Models;

use App\Enums\CommunicationDirection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Communication extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'client_id',
        'direction',
        'subject',
        'body',
        'from_email',
        'to_email',
        'read',
    ];

    protected function casts(): array
    {
        return [
            'direction' => CommunicationDirection::class,
            'read' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    public function isReceived(): bool
    {
        return $this->direction === CommunicationDirection::Received;
    }

    public function isSent(): bool
    {
        return $this->direction === CommunicationDirection::Sent;
    }
}
