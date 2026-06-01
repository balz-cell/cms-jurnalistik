<?php

namespace App\Enums;

enum MemberStatus: string
{
    case AKTIF = 'aktif';
    case ALUMNI = 'alumni';
    case NONAKTIF = 'nonaktif';

    public function label(): string
    {
        return match($this) {
            self::AKTIF => 'Aktif',
            self::ALUMNI => 'Alumni',
            self::NONAKTIF => 'Nonaktif',
        };
    }
}