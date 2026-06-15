<?php

namespace App\Enums;

enum StockOutStatus: string
{
    case OnProgress = 'on_progress';
    case Selesai = 'selesai';
    case Batal = 'batal';

    public function label(): string
    {
        return match ($this) {
            self::OnProgress => 'On Progress',
            self::Selesai => 'Selesai',
            self::Batal => 'Batal',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::OnProgress => 'var(--yellow)',
            self::Selesai => 'var(--green)',
            self::Batal => 'var(--red)',
        };
    }

    public function badgeClass(): string
    {
        return match ($this) {
            self::OnProgress => 'badge-warn',
            self::Selesai => 'badge-green',
            self::Batal => 'badge-red',
        };
    }
}
