<?php

namespace App\Support;

/**
 * Utility untuk konversi antar satuan berat
 */
class WeightConverter
{
    // Nilai dasar dalam milligram (mg)
    private const UNITS = [
        'mg' => 1,
        'g' => 1_000,
        'kg' => 1_000_000,
    ];

    /**
     * Konversi berat dari satuan sumber ke satuan target
     *
     * @param float $value Nilai berat
     * @param string $fromUnit Satuan asal (mg, g, kg)
     * @param string $toUnit Satuan tujuan (mg, g, kg)
     * @return float Nilai yang sudah dikonversi
     */
    public static function convert(float $value, string $fromUnit, string $toUnit): float
    {
        $fromUnit = strtolower($fromUnit);
        $toUnit = strtolower($toUnit);

        if (!isset(self::UNITS[$fromUnit]) || !isset(self::UNITS[$toUnit])) {
            return $value; // Return as-is jika satuan tidak dikenal
        }

        if ($fromUnit === $toUnit) {
            return $value;
        }

        // Konversi ke mg dulu, kemudian ke satuan target
        $inMg = $value * self::UNITS[$fromUnit];

        return $inMg / self::UNITS[$toUnit];
    }

    /**
     * Validasi apakah satuan berat valid
     */
    public static function isValidUnit(string $unit): bool
    {
        return isset(self::UNITS[strtolower($unit)]);
    }

    /**
     * Dapatkan list satuan yang valid
     */
    public static function getValidUnits(): array
    {
        return array_keys(self::UNITS);
    }
}
