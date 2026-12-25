<?php

namespace App\Enums;

enum UserRole: string
{
    case Citizen = 'citizen';
    case Admin = 'admin';

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    public function label(): string
    {
        return match ($this) {
            self::Citizen => 'Citizen',
            self::Admin => 'Admin',
        };
    }

    public function isAdmin(): bool
    {
        return $this === self::Admin;
    }

    public function isCitizen(): bool
    {
        return $this === self::Citizen;
    }
}
