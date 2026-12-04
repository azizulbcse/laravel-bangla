<?php

declare(strict_types=1);

namespace FringeByte\Bangla\Tests\Unit;

use FringeByte\Bangla\Bangla;
use InvalidArgumentException;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class AmountTest extends TestCase
{
    /** @return array<string, array{int|float|string|null, string}> */
    public static function takaCases(): array
    {
        return [
            'zero' => [0, '৳ ০'],
            'null' => [null, '৳ ০'],
            'empty string' => ['', '৳ ০'],
            'hundreds' => [500, '৳ ৫০০'],
            'thousand' => [1000, '৳ ১,০০০'],
            'ten thousand' => [15000, '৳ ১৫,০০০'],
            'lakh' => [100000, '৳ ১,০০,০০০'],
            'lakhs' => [1964000, '৳ ১৯,৬৪,০০০'],
            'crore' => [10000000, '৳ ১,০০,০০,০০০'],
            'hundred crore' => [1234567890, '৳ ১,২৩,৪৫,৬৭,৮৯০'],
            'paisa shown' => [1250.5, '৳ ১,২৫০.৫০'],
            'paisa rounded' => [99.999, '৳ ১০০'],
            'round half up' => ['10.005', '৳ ১০.০১'],
            'no paisa when zero' => [1250.00, '৳ ১,২৫০'],
            'negative' => [-2500, '-৳ ২,৫০০'],
            'negative paisa' => [-0.5, '-৳ ০.৫০'],
            'negative zero' => [-0.001, '৳ ০'],
            'numeric string' => ['246000', '৳ ২,৪৬,০০০'],
            'string with commas' => ['2,46,000', '৳ ২,৪৬,০০০'],
            'Bangla digits in' => ['১৯৬৪০০০', '৳ ১৯,৬৪,০০০'],
            'leading zeros' => ['000150', '৳ ১৫০'],
            'beyond int precision' => ['98765432109876543210', '৳ ৯,৮৭,৬৫,৪৩,২১,০৯,৮৭,৬৫,৪৩,২১০'],
            'carry to whole' => ['9999.995', '৳ ১০,০০০'],
        ];
    }

    #[DataProvider('takaCases')]
    public function test_taka(int|float|string|null $amount, string $expected): void
    {
        $this->assertSame($expected, Bangla::taka($amount));
    }

    public function test_taka_without_symbol_or_in_english_digits(): void
    {
        $this->assertSame('১৯,৬৪,০০০', Bangla::taka(1964000, symbol: false));
        $this->assertSame('৳ 19,64,000', Bangla::taka(1964000, bangla: false));
    }

    public function test_number_grouping_and_fixed_decimals(): void
    {
        $this->assertSame('12,34,567', Bangla::number(1234567, bangla: false));
        $this->assertSame('১,২৩৪.০০', Bangla::number(1234, decimals: 2));
        $this->assertSame('1,234.5', Bangla::number(1234.5, bangla: false, decimals: 1));
        $this->assertSame('1,235', Bangla::number('1234.6', bangla: false, decimals: 0));
        $this->assertSame('1,234.6', Bangla::number('1234.56', bangla: false, decimals: 1));
        $this->assertSame('10,000.0', Bangla::number('9999.96', bangla: false, decimals: 1));
        $this->assertSame('-1,00,000', Bangla::number(-100000, bangla: false));
    }

    public function test_bad_decimals_rejected(): void
    {
        $this->expectException(InvalidArgumentException::class);
        Bangla::number(1, decimals: 3);
    }

    /** @return list<array{string}> */
    public static function badAmounts(): array
    {
        return [['abc'], ['12.3.4'], ['১২a'], ['-'], ['.']];
    }

    #[DataProvider('badAmounts')]
    public function test_invalid_amount_strings_throw(string $value): void
    {
        $this->expectException(InvalidArgumentException::class);
        Bangla::taka($value);
    }

    public function test_infinite_float_throws(): void
    {
        $this->expectException(InvalidArgumentException::class);
        Bangla::taka(INF);
    }

    public function test_digits_both_ways(): void
    {
        $this->assertSame('২০২৬', Bangla::digits(2026));
        $this->assertSame('০১৭১১-০০০০০০', Bangla::digits('01711-000000'));
        $this->assertSame('M-০০৪', Bangla::digits('M-004'));
        $this->assertSame('01711', Bangla::toEnglishDigits('০১৭১১'));
        $this->assertSame('২০২৬', Bangla::digits(Bangla::toEnglishDigits('২০২৬')));
    }
}
