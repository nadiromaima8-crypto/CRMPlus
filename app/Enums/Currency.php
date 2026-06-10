<?php

namespace App\Enums;

enum Currency: string
{
    case USD = 'USD';
    case EUR = 'EUR';
    case MAD = 'MAD';

    public function symbol(): string
    {
        return match ($this) {
            self::USD => '$',
            self::EUR => '€',
            self::MAD => 'د.م.',
        };
    }

    public function label(): string
    {
        return match ($this) {
            self::USD => 'US Dollar',
            self::EUR => 'Euro',
            self::MAD => 'Moroccan Dirham',
        };
    }

    public function format(float $amount): string
    {
        return $this->symbol().number_format($amount, 2);
    }
}
