<?php

namespace App\Services;

class PredictionService
{
    public static function midpoint(?string $range): ?float
    {
        if (!$range) return null;
        $clean = trim($range);
        if (!str_contains($clean, '-')) return null;
        [$a, $b] = array_map('trim', explode('-', $clean, 2));
        $a = floatval(preg_replace('/[^0-9.]/', '', $a));
        $b = floatval(preg_replace('/[^0-9.]/', '', $b));
        if ($a === 0.0 && $b === 0.0) return null;
        return ($a + $b) / 2.0;
    }

    public static function genderBin(?string $gender): ?int
    {
        if (!$gender) return null;
        $g = strtolower($gender);
        if ($g === 'male') return 0;
        if ($g === 'female') return 1;
        return null;
    }

    public static function sum(array $vals): int
    {
        return array_reduce($vals, fn($c,$v)=>$c + intval($v ?? 0), 0);
    }

    public static function phqSeverity(int $t): string
    {
        return match (true) {
            $t <= 4 => 'None',
            $t <= 9 => 'Mild',
            $t <= 14 => 'Moderate',
            $t <= 19 => 'Moderately Severe',
            default => 'Severe',
        };
    }

    public static function gadSeverity(int $t): string
    {
        return match (true) {
            $t <= 4 => 'Minimal',
            $t <= 9 => 'Mild',
            $t <= 14 => 'Moderate',
            default => 'Severe',
        };
    }

    public static function pssSeverity(int $t): string
    {
        return match (true) {
            $t <= 13 => 'Low',
            $t <= 26 => 'Moderate',
            default => 'High',
        };
    }
}
