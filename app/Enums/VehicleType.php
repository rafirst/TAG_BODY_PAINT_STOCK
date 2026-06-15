<?php

namespace App\Enums;

enum VehicleType: string
{
    case AVANZA_TYPE_A = 'Avanza Type A';
    case AVANZA_TYPE_G = 'Avanza Type G';
    case AVANZA_TYPE_S = 'Avanza Type S';
    case INNOVA_TYPE_E = 'Innova Type E';
    case INNOVA_TYPE_G = 'Innova Type G';
    case INNOVA_TYPE_V = 'Innova Type V';
    case INNOVA_CRYSTA = 'Innova Crysta';
    case INNOVA_ZENIX = 'Innova Zenix';
    case FORTUNER_TYPE_4X2 = 'Fortuner Type 4x2';
    case FORTUNER_TYPE_4X4 = 'Fortuner Type 4x4';
    case KIJANG = 'Kijang';
    case LAINNYA = 'Lainnya';

    public function label(): string
    {
        return $this->value;
    }
}
