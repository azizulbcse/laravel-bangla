<?php

declare(strict_types=1);

namespace FringeByte\Bangla\Tests\Unit;

use DateTime;
use DateTimeImmutable;
use FringeByte\Bangla\Bangla;
use InvalidArgumentException;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class DateTest extends TestCase
{
    public function test_short_and_long_dates(): void
    {
        $this->assertSame('০৪ ডিসে ২০২৬', Bangla::date('2026-12-04'));
        $this->assertSame('৪ ডিসেম্বর ২০২৬', Bangla::date('2026-12-04', long: true));
        $this->assertSame('৩১ জানুয়ারি ২০২৫', Bangla::date(new DateTime('2025-01-31'), long: true));
        $this->assertSame('', Bangla::date(null));
        $this->assertSame('', Bangla::date(''));
    }

    public function test_every_month_name(): void
    {
        foreach (range(1, 12) as $m) {
            $this->assertStringContainsString(Bangla::monthName($m, short: true), Bangla::date(sprintf('2026-%02d-15', $m)));
        }
        $this->assertSame('ফেব্রুয়ারি', Bangla::monthName(2));
        $this->expectException(InvalidArgumentException::class);
        Bangla::monthName(13);
    }

    public function test_date_time_and_day_name(): void
    {
        $this->assertSame('০৪ ডিসে ২০২৬, ১০:১৩ PM', Bangla::dateTime('2026-12-04 22:13:00'));
        $this->assertSame('০৪ ডিসে ২০২৬, ০৯:০৫ AM', Bangla::dateTime(new DateTimeImmutable('2026-12-04 09:05')));
        $this->assertSame('শুক্রবার', Bangla::dayName('2026-12-04'));
        $this->assertSame('রবিবার', Bangla::dayName('2026-12-06'));
    }

    public function test_unix_timestamp_uses_default_timezone(): void
    {
        $tz = date_default_timezone_get();
        date_default_timezone_set('Asia/Dhaka');
        try {
            // 2026-12-03 20:00 UTC is already 4 December in Dhaka
            $this->assertSame('০৪ ডিসে ২০২৬', Bangla::date((new DateTimeImmutable('2026-12-03 20:00:00 UTC'))->getTimestamp()));
        } finally {
            date_default_timezone_set($tz);
        }
    }

    public function test_month_range(): void
    {
        $this->assertSame('নভে ২০২৬', Bangla::monthRange('2026-11-01', '2026-11-30'));
        $this->assertSame('অক্টো–ডিসে ২০২৬', Bangla::monthRange('2026-10-01', '2026-12-31'));
        $this->assertSame('নভে ২০২৬–জানু ২০২৭', Bangla::monthRange('2026-11-01', '2027-01-31'));
    }

    /** @return array<string, array{string, string}> */
    public static function relative(): array
    {
        return [
            'today' => ['2026-12-04 08:00', 'আজ'],
            'yesterday' => ['2026-12-03 23:59', 'গতকাল'],
            'tomorrow' => ['2026-12-05', 'আগামীকাল'],
            'days ago' => ['2026-11-22', '১২ দিন আগে'],
            'days ahead' => ['2026-12-14', '১০ দিন পরে'],
            'months ago' => ['2026-09-01', '৩ মাস আগে'],
            'years ago' => ['2024-11-01', '২ বছর আগে'],
            'year ahead' => ['2027-12-10', '১ বছর পরে'],
        ];
    }

    #[DataProvider('relative')]
    public function test_ago(string $date, string $expected): void
    {
        $this->assertSame($expected, Bangla::ago($date, now: '2026-12-04 15:00'));
    }

    public function test_ago_counts_calendar_days_not_hours(): void
    {
        // 2 hours apart but on different days → গতকাল, not আজ
        $this->assertSame('গতকাল', Bangla::ago('2026-12-03 23:00', now: '2026-12-04 01:00'));
        $this->assertSame('', Bangla::ago(null));
    }
}
