<?php

namespace App\Support;

class Msisdn
{
    public static function normalizeRwanda(?string $phone): ?string
    {
        if (!$phone) {
            return null;
        }

        $digits = preg_replace('/\D+/', '', $phone) ?? '';
        if ($digits === '') {
            return null;
        }

        if (str_starts_with($digits, '2507') && strlen($digits) === 12) {
            return $digits;
        }

        if (str_starts_with($digits, '07') && strlen($digits) === 10) {
            return '250' . substr($digits, 1);
        }

        if (str_starts_with($digits, '7') && strlen($digits) === 9) {
            return '250' . $digits;
        }

        return $digits;
    }
}
