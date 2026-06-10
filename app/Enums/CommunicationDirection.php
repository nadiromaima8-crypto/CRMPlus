<?php

namespace App\Enums;

enum CommunicationDirection: string
{
    case Sent = 'sent';
    case Received = 'received';

    public function label(): string
    {
        return match ($this) {
            self::Sent => 'Sent',
            self::Received => 'Received',
        };
    }
}
