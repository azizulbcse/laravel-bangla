<?php

declare(strict_types=1);

namespace FringeByte\Bangla;

/**
 * Bangladeshi mobile numbers in one shape: 01XXXXXXXXX (11 digits).
 * "+880 1711-000000", "8801711000000", "01711 000000" and "০১৭১১০০০০০০" are all the same number.
 */
final class BdPhone
{
    /** Operator by prefix. Numbers ported to another operator (MNP) keep their old prefix. */
    public const OPERATORS = [
        '013' => 'Grameenphone',
        '017' => 'Grameenphone',
        '014' => 'Banglalink',
        '019' => 'Banglalink',
        '015' => 'Teletalk',
        '016' => 'Airtel',
        '018' => 'Robi',
    ];

    /** Returns 01XXXXXXXXX, or null when the input is not a Bangladeshi mobile number. */
    public static function normalize(?string $input): ?string
    {
        if ($input === null) {
            return null;
        }

        $digits = (string) preg_replace('/\D+/', '', Bangla::toEnglishDigits($input));

        if (str_starts_with($digits, '00880')) {
            $digits = substr($digits, 4);
        } elseif (str_starts_with($digits, '880')) {
            $digits = substr($digits, 2);
        } elseif (strlen($digits) === 10 && str_starts_with($digits, '1')) {
            $digits = '0'.$digits;
        }

        return preg_match('/^01[3-9]\d{8}$/', $digits) === 1 ? $digits : null;
    }

    public static function isValid(?string $input): bool
    {
        return self::normalize($input) !== null;
    }

    /** 8801712345678 — for SMS gateways and WhatsApp links (wa.me/8801712345678). */
    public static function international(?string $input, bool $plus = false): ?string
    {
        $n = self::normalize($input);

        return $n === null ? null : ($plus ? '+88' : '88').$n;
    }

    /** 01712-345678 (or ০১৭১২-৩৪৫৬৭৮ with $bangla = true) */
    public static function format(?string $input, bool $bangla = false): ?string
    {
        $n = self::normalize($input);
        if ($n === null) {
            return null;
        }
        $text = substr($n, 0, 5).'-'.substr($n, 5);

        return $bangla ? Bangla::digits($text) : $text;
    }

    /** Grameenphone, Banglalink, Robi, Airtel or Teletalk — by prefix. */
    public static function operator(?string $input): ?string
    {
        $n = self::normalize($input);

        return $n === null ? null : self::OPERATORS[substr($n, 0, 3)] ?? null;
    }
}
