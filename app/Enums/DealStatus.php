<?php

namespace App\Enums;

enum DealStatus: string
{
    case Negotiation = 'Negotiation';
    case Proposal = 'Proposal';
    case Won = 'Won';
    case Lost = 'Lost';

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
