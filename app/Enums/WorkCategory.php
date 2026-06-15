<?php

namespace App\Enums;

enum WorkCategory: string
{
    case KETOK = 'ketok';
    case DEMPUL = 'dempul';
    case CAT = 'cat';
    case POLES = 'poles';
    case BODY_PARTS = 'b/p';
    case FINISHING = 'finishing';

    public function label(): string
    {
        return match ($this) {
            self::KETOK => 'Ketok',
            self::DEMPUL => 'Dempul',
            self::CAT => 'Cat',
            self::POLES => 'Poles',
            self::BODY_PARTS => 'B/P (Body Parts)',
            self::FINISHING => 'Finishing',
        };
    }
}
