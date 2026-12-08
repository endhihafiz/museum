<?php

namespace App\Services;

use App\Models\Kunjungan;

class KunjunganService
{
    /**
     * Default structure for new kunjungan entry
     */
    public static function getDefaultStructure(): array
    {
        return [
            'paud' => 0,
            'sd' => 0,
            'smp' => 0,
            'sma' => 0,
            'wna' => 0,
            'umum' => 0,
            'penelitian' => 0,
            'gratis' => 0,
        ];
    }

    /**
     * Get or create kunjungan for today
     */
    public static function getOrCreateToday(): Kunjungan
    {
        return Kunjungan::firstOrCreate(
            ['tanggal' => today()],
            self::getDefaultStructure()
        );
    }

    /**
     * Normalize validation data - set null values to 0
     */
    public static function normalizeData(array $data): array
    {
        $fields = ['paud', 'sd', 'smp', 'sma', 'wna', 'umum', 'penelitian', 'gratis'];

        foreach ($fields as $field) {
            $data[$field] = $data[$field] ?? 0;
        }

        return $data;
    }

    /**
     * Valid categories for kunjungan
     */
    public static function getValidCategories(): array
    {
        return ['paud', 'sd', 'smp', 'sma', 'wna', 'umum', 'penelitian', 'gratis'];
    }
}
