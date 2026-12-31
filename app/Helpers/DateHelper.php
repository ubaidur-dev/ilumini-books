<?php

use Illuminate\Support\Carbon;

if (! function_exists('us_date')) {
    











    function us_date($value, bool $withTime = false, string $fallback = '—'): string
    {
        if (empty($value)) {
            return $fallback;
        }

        try {
            $date = $value instanceof DateTimeInterface
                ? Carbon::instance($value)
                : Carbon::parse($value);
        } catch (\Throwable $e) {
            return $fallback;
        }

        return $date->format($withTime ? 'M j, Y g:i A' : 'M j, Y');
    }
}
