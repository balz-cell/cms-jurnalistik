<?php

namespace App\Enums;

enum UserRole: string
{
    case USER = 'user';
    case ANGGOTA_JURNALS = 'anggota_jurnals';
    case KONTRIBUTOR = 'kontributor';
    case ADMIN = 'admin';

    public function label(): string
    {
        return match($this) {
            self::USER => 'User',
            self::ANGGOTA_JURNALS => 'Anggota Jurnals',
            self::KONTRIBUTOR => 'Kontributor',
            self::ADMIN => 'Admin',
        };
    }

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}