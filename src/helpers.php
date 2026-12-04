<?php

declare(strict_types=1);

use FringeByte\Bangla\Bangla;

if (! function_exists('taka')) {
    /** taka(1964000) → ৳ ১৯,৬৪,০০০ */
    function taka(int|float|string|null $amount, bool $symbol = true): string
    {
        return Bangla::taka($amount, $symbol);
    }
}

if (! function_exists('taka_in_words')) {
    /** taka_in_words(15000) → পনেরো হাজার টাকা মাত্র */
    function taka_in_words(int|float|string|null $amount): string
    {
        return Bangla::inWords($amount);
    }
}

if (! function_exists('bangla_digits')) {
    /** bangla_digits(2026) → ২০২৬ */
    function bangla_digits(string|int|float $value): string
    {
        return Bangla::digits($value);
    }
}

if (! function_exists('bangla_date')) {
    /** bangla_date('2026-12-04') → ০৪ ডিসে ২০২৬ */
    function bangla_date(DateTimeInterface|string|int|null $date, bool $long = false): string
    {
        return Bangla::date($date, $long);
    }
}
