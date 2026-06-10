<?php

namespace App\Enums;

enum ClientStatus: string
{
    case Active = 'Active';
    case Inactive = 'Inactive';
    case Pending = 'Pending';

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
