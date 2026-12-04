<?php

declare(strict_types=1);

namespace FringeByte\Bangla;

use DateTimeImmutable;
use DateTimeInterface;
use DateTimeZone;
use InvalidArgumentException;

/**
 * Bangla formatting for amounts, numbers and dates.
 *
 *   Bangla::taka(1964000)          // ৳ ১৯,৬৪,০০০
 *   Bangla::inWords(801550)        // আট লক্ষ এক হাজার পাঁচ শত পঞ্চাশ টাকা মাত্র
 *   Bangla::digits(2026)           // ২০২৬
 *   Bangla::date('2026-12-04')     // ০৪ ডিসে ২০২৬
 */
final class Bangla
{
    public const DIGITS = ['০', '১', '২', '৩', '৪', '৫', '৬', '৭', '৮', '৯'];

    public const MONTHS = ['জানুয়ারি', 'ফেব্রুয়ারি', 'মার্চ', 'এপ্রিল', 'মে', 'জুন', 'জুলাই', 'আগস্ট', 'সেপ্টেম্বর', 'অক্টোবর', 'নভেম্বর', 'ডিসেম্বর'];

    public const MONTHS_SHORT = ['জানু', 'ফেব্রু', 'মার্চ', 'এপ্রিল', 'মে', 'জুন', 'জুলাই', 'আগস্ট', 'সেপ্টে', 'অক্টো', 'নভে', 'ডিসে'];

    public const DAYS = ['রবিবার', 'সোমবার', 'মঙ্গলবার', 'বুধবার', 'বৃহস্পতিবার', 'শুক্রবার', 'শনিবার'];

    private const UNDER_100 = [
        'শূন্য', 'এক', 'দুই', 'তিন', 'চার', 'পাঁচ', 'ছয়', 'সাত', 'আট', 'নয়',
        'দশ', 'এগারো', 'বারো', 'তেরো', 'চৌদ্দ', 'পনেরো', 'ষোলো', 'সতেরো', 'আঠারো', 'উনিশ',
        'বিশ', 'একুশ', 'বাইশ', 'তেইশ', 'চব্বিশ', 'পঁচিশ', 'ছাব্বিশ', 'সাতাশ', 'আঠাশ', 'ঊনত্রিশ',
        'ত্রিশ', 'একত্রিশ', 'বত্রিশ', 'তেত্রিশ', 'চৌত্রিশ', 'পঁয়ত্রিশ', 'ছত্রিশ', 'সাঁইত্রিশ', 'আটত্রিশ', 'ঊনচল্লিশ',
        'চল্লিশ', 'একচল্লিশ', 'বিয়াল্লিশ', 'তেতাল্লিশ', 'চুয়াল্লিশ', 'পঁয়তাল্লিশ', 'ছেচল্লিশ', 'সাতচল্লিশ', 'আটচল্লিশ', 'ঊনপঞ্চাশ',
        'পঞ্চাশ', 'একান্ন', 'বাহান্ন', 'তিপ্পান্ন', 'চুয়ান্ন', 'পঞ্চান্ন', 'ছাপ্পান্ন', 'সাতান্ন', 'আটান্ন', 'ঊনষাট',
        'ষাট', 'একষট্টি', 'বাষট্টি', 'তেষট্টি', 'চৌষট্টি', 'পঁয়ষট্টি', 'ছেষট্টি', 'সাতষট্টি', 'আটষট্টি', 'ঊনসত্তর',
        'সত্তর', 'একাত্তর', 'বাহাত্তর', 'তিয়াত্তর', 'চুয়াত্তর', 'পঁচাত্তর', 'ছিয়াত্তর', 'সাতাত্তর', 'আটাত্তর', 'ঊনআশি',
        'আশি', 'একাশি', 'বিরাশি', 'তিরাশি', 'চুরাশি', 'পঁচাশি', 'ছিয়াশি', 'সাতাশি', 'আটাশি', 'ঊননব্বই',
        'নব্বই', 'একানব্বই', 'বিরানব্বই', 'তিরানব্বই', 'চুরানব্বই', 'পঁচানব্বই', 'ছিয়ানব্বই', 'সাতানব্বই', 'আটানব্বই', 'নিরানব্বই',
    ];

    // ─── Digits ─────────────────────────────────────────────────────────

    /** 2026 → ২০২৬. Anything that is not an ASCII digit is left as it is. */
    public static function digits(string|int|float $value): string
    {
        return strtr((string) $value, ['0' => '০', '1' => '১', '2' => '২', '3' => '৩', '4' => '৪', '5' => '৫', '6' => '৬', '7' => '৭', '8' => '৮', '9' => '৯']);
    }

    /** ০১৭১১ → 01711 — for user input typed on a Bangla keyboard. */
    public static function toEnglishDigits(string $value): string
    {
        return strtr($value, ['০' => '0', '১' => '1', '২' => '2', '৩' => '3', '৪' => '4', '৫' => '5', '৬' => '6', '৭' => '7', '৮' => '8', '৯' => '9']);
    }

    // ─── Amounts ────────────────────────────────────────────────────────

    /**
     * Lakh/crore grouping: 1964000 → ১৯,৬৪,০০০ (or 19,64,000 with $bangla = false).
     * Paisa are shown only when there are any, unless $decimals is given.
     */
    public static function number(int|float|string|null $value, bool $bangla = true, ?int $decimals = null): string
    {
        if ($decimals !== null && ($decimals < 0 || $decimals > 2)) {
            throw new InvalidArgumentException('Decimals must be 0, 1 or 2.');
        }
        [$negative, $whole, $paisa] = self::split($value);

        if ($decimals !== null && $decimals < 2) {
            // round half-up to fewer places: 1234.56 → 1235 (0) or 1234.6 (1)
            $step = $decimals === 0 ? 100 : 10;
            $paisa = intdiv($paisa + intdiv($step, 2), $step) * $step;
            if ($paisa === 100) {
                $paisa = 0;
                $whole = self::increment($whole);
            }
        }

        $text = self::group($whole);
        if ($decimals !== null) {
            $text .= $decimals > 0 ? '.'.substr(str_pad((string) $paisa, 2, '0', STR_PAD_LEFT), 0, $decimals) : '';
        } elseif ($paisa > 0) {
            $text .= '.'.str_pad((string) $paisa, 2, '0', STR_PAD_LEFT);
        }

        $text = ($negative && ($whole !== '0' || $paisa > 0) ? '-' : '').$text;

        return $bangla ? self::digits($text) : $text;
    }

    /** 1964000 → ৳ ১৯,৬৪,০০০ · 1250.5 → ৳ ১,২৫০.৫০ · -500 → -৳ ৫০০ */
    public static function taka(int|float|string|null $amount, bool $symbol = true, bool $bangla = true): string
    {
        $text = self::number($amount, $bangla);
        $negative = str_starts_with($text, '-');
        $text = ltrim($text, '-');

        return ($negative ? '-' : '').($symbol ? '৳ ' : '').$text;
    }

    /** 1215 → এক হাজার দুই শত পনেরো (Bangladeshi system: কোটি, লক্ষ, হাজার, শত). */
    public static function words(int $number): string
    {
        if ($number < 0) {
            return 'ঋণাত্মক '.self::words(-$number);
        }
        if ($number < 100) {
            return self::UNDER_100[$number];
        }

        $parts = [];
        foreach ([[10_000_000, 'কোটি'], [100_000, 'লক্ষ'], [1_000, 'হাজার'], [100, 'শত']] as [$unit, $word]) {
            if ($number >= $unit) {
                // the part above a crore can itself be large: ১২৫ কোটি
                $parts[] = self::words(intdiv($number, $unit)).' '.$word;
                $number %= $unit;
            }
        }
        if ($number > 0) {
            $parts[] = self::UNDER_100[$number];
        }

        return implode(' ', $parts);
    }

    /**
     * Amount in words for receipts and vouchers:
     * 15000 → পনেরো হাজার টাকা মাত্র · 1250.5 → এক হাজার দুই শত পঞ্চাশ টাকা পঞ্চাশ পয়সা মাত্র
     */
    public static function inWords(int|float|string|null $amount): string
    {
        [$negative, $whole, $paisa] = self::split($amount);

        if (strlen($whole) > 18) {
            throw new InvalidArgumentException('Amount is too large to write in words.');
        }
        $taka = (int) $whole;

        if ($taka === 0 && $paisa > 0) {
            $text = self::words($paisa).' পয়সা';
        } else {
            $text = self::words($taka).' টাকা'.($paisa > 0 ? ' '.self::words($paisa).' পয়সা' : '');
        }

        return ($negative && ($taka > 0 || $paisa > 0) ? 'ঋণাত্মক ' : '').$text.' মাত্র';
    }

    // ─── Dates ──────────────────────────────────────────────────────────

    /** ০৪ ডিসে ২০২৬ — or ৪ ডিসেম্বর ২০২৬ with $long = true. Empty input gives ''. */
    public static function date(DateTimeInterface|string|int|null $date, bool $long = false): string
    {
        $d = self::toDate($date);
        if ($d === null) {
            return '';
        }

        return $long
            ? self::digits($d->format('j')).' '.self::MONTHS[(int) $d->format('n') - 1].' '.self::digits($d->format('Y'))
            : self::digits($d->format('d')).' '.self::MONTHS_SHORT[(int) $d->format('n') - 1].' '.self::digits($d->format('Y'));
    }

    /** ০৪ ডিসে ২০২৬, ১০:১৩ PM */
    public static function dateTime(DateTimeInterface|string|int|null $date): string
    {
        $d = self::toDate($date);

        return $d === null ? '' : self::date($d).', '.self::digits($d->format('h:i')).' '.$d->format('A');
    }

    /** শুক্রবার */
    public static function dayName(DateTimeInterface|string|int $date): string
    {
        return self::DAYS[(int) self::toDate($date)?->format('w')];
    }

    /** 12 → ডিসেম্বর (or ডিসে with $short = true) */
    public static function monthName(int $month, bool $short = false): string
    {
        if ($month < 1 || $month > 12) {
            throw new InvalidArgumentException('Month must be between 1 and 12.');
        }

        return ($short ? self::MONTHS_SHORT : self::MONTHS)[$month - 1];
    }

    /** অক্টো–ডিসে ২০২৬ · নভে ২০২৬–জানু ২০২৭ · নভে ২০২৬ */
    public static function monthRange(DateTimeInterface|string|int $from, DateTimeInterface|string|int $to): string
    {
        $a = self::toDate($from);
        $b = self::toDate($to);
        if ($a === null || $b === null) {
            return '';
        }
        $m = self::MONTHS_SHORT;
        [$am, $ay, $bm, $by] = [(int) $a->format('n') - 1, $a->format('Y'), (int) $b->format('n') - 1, $b->format('Y')];

        if ($ay === $by && $am === $bm) {
            return $m[$am].' '.self::digits($ay);
        }

        return $ay === $by
            ? $m[$am].'–'.$m[$bm].' '.self::digits($by)
            : $m[$am].' '.self::digits($ay).'–'.$m[$bm].' '.self::digits($by);
    }

    /**
     * Calendar-day distance in words: আজ · গতকাল · আগামীকাল · ১২ দিন আগে · ৩ মাস আগে · ২ বছর পরে.
     * $now defaults to today in the date's timezone.
     */
    public static function ago(DateTimeInterface|string|int|null $date, DateTimeInterface|string|int|null $now = null): string
    {
        $d = self::toDate($date);
        if ($d === null) {
            return '';
        }
        $today = self::toDate($now) ?? new DateTimeImmutable('now', $d->getTimezone());

        $from = new DateTimeImmutable($d->format('Y-m-d'), new DateTimeZone('UTC'));
        $to = new DateTimeImmutable($today->format('Y-m-d'), new DateTimeZone('UTC'));
        $days = (int) $from->diff($to)->format('%r%a');
        $abs = abs($days);
        $suffix = $days >= 0 ? ' আগে' : ' পরে';

        return match (true) {
            $days === 0 => 'আজ',
            $days === 1 => 'গতকাল',
            $days === -1 => 'আগামীকাল',
            $abs < 30 => self::digits($abs).' দিন'.$suffix,
            $abs < 365 => self::digits(intdiv($abs, 30)).' মাস'.$suffix,
            default => self::digits(intdiv($abs, 365)).' বছর'.$suffix,
        };
    }

    // ─── Internals ──────────────────────────────────────────────────────

    /**
     * Any amount → [negative, whole-taka digits, paisa 0–99], rounded half-up to 2 decimals.
     * Strings are handled digit by digit, so very large amounts never lose precision.
     *
     * @return array{0: bool, 1: string, 2: int}
     */
    private static function split(int|float|string|null $value): array
    {
        if ($value === null || $value === '') {
            return [false, '0', 0];
        }
        if (is_int($value)) {
            return [$value < 0, ltrim((string) $value, '-'), 0];
        }
        if (is_float($value)) {
            if (! is_finite($value)) {
                throw new InvalidArgumentException('Amount must be a finite number.');
            }
            $value = sprintf('%.2f', round($value, 2));
        }

        $s = str_replace([',', ' ', '৳'], '', self::toEnglishDigits(trim($value)));
        if (! preg_match('/^([+-]?)(\d*)(?:\.(\d*))?$/', $s, $m) || ($m[2] === '' && ($m[3] ?? '') === '')) {
            throw new InvalidArgumentException("Not a valid amount: {$value}");
        }

        $whole = ltrim($m[2], '0') ?: '0';
        $decimals = str_pad($m[3] ?? '', 3, '0');
        $paisa = (int) substr($decimals, 0, 2);
        if ((int) $decimals[2] >= 5) {
            $paisa++;
        }
        if ($paisa === 100) {
            $paisa = 0;
            $whole = self::increment($whole);
        }

        return [$m[1] === '-', $whole, $paisa];
    }

    private static function increment(string $digits): string
    {
        $i = strlen($digits) - 1;
        while ($i >= 0 && $digits[$i] === '9') {
            $digits[$i] = '0';
            $i--;
        }

        return $i < 0 ? '1'.$digits : substr_replace($digits, (string) ((int) $digits[$i] + 1), $i, 1);
    }

    /** last three digits, then pairs: 1234567 → 12,34,567 */
    private static function group(string $whole): string
    {
        if (strlen($whole) <= 3) {
            return $whole;
        }
        $rest = substr($whole, 0, -3);

        return strrev(implode(',', str_split(strrev($rest), 2))).','.substr($whole, -3);
    }

    private static function toDate(DateTimeInterface|string|int|null $date): ?DateTimeImmutable
    {
        return match (true) {
            $date === null, $date === '' => null,
            $date instanceof DateTimeImmutable => $date,
            $date instanceof DateTimeInterface => DateTimeImmutable::createFromInterface($date),
            is_int($date) => (new DateTimeImmutable('@'.$date))->setTimezone(new DateTimeZone(date_default_timezone_get())),
            default => new DateTimeImmutable($date),
        };
    }
}
