<?php

declare(strict_types=1);

namespace FringeByte\Bangla\Tests\Unit;

use FringeByte\Bangla\Bangla;
use InvalidArgumentException;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class WordsTest extends TestCase
{
    /** @return array<string, array{int, string}> */
    public static function numbers(): array
    {
        return [
            'zero' => [0, 'শূন্য'],
            'one' => [1, 'এক'],
            'eleven' => [11, 'এগারো'],
            'twenty-five' => [25, 'পঁচিশ'],
            'forty-two' => [42, 'বিয়াল্লিশ'],
            'seventy-one' => [71, 'একাত্তর'],
            'ninety-nine' => [99, 'নিরানব্বই'],
            'hundred' => [100, 'এক শত'],
            'hundred and one' => [101, 'এক শত এক'],
            'thousand' => [1000, 'এক হাজার'],
            'mixed' => [1215, 'এক হাজার দুই শত পনেরো'],
            'lakh' => [100000, 'এক লক্ষ'],
            'lakh and one' => [100001, 'এক লক্ষ এক'],
            'crore' => [10000000, 'এক কোটি'],
            'all units' => [12345678, 'এক কোটি তেইশ লক্ষ পঁয়তাল্লিশ হাজার ছয় শত আটাত্তর'],
            'hundred crore' => [1000000000, 'এক শত কোটি'],
            'big crore part' => [125_00_00_000, 'এক শত পঁচিশ কোটি'],
            'negative' => [-5, 'ঋণাত্মক পাঁচ'],
        ];
    }

    #[DataProvider('numbers')]
    public function test_words(int $n, string $expected): void
    {
        $this->assertSame($expected, Bangla::words($n));
    }

    public function test_every_number_below_100_has_its_own_unique_word(): void
    {
        $words = array_map(Bangla::words(...), range(0, 99));

        $this->assertCount(100, array_unique($words));
        foreach ($words as $w) {
            $this->assertMatchesRegularExpression('/^\p{Bengali}+$/u', $w);
        }
    }

    /** @return array<string, array{int|float|string|null, string}> */
    public static function amounts(): array
    {
        return [
            'zero' => [0, 'শূন্য টাকা মাত্র'],
            'null' => [null, 'শূন্য টাকা মাত্র'],
            'simple' => [15000, 'পনেরো হাজার টাকা মাত্র'],
            'receipt' => [801550, 'আট লক্ষ এক হাজার পাঁচ শত পঞ্চাশ টাকা মাত্র'],
            'with paisa' => [1250.5, 'এক হাজার দুই শত পঞ্চাশ টাকা পঞ্চাশ পয়সা মাত্র'],
            'paisa only' => [0.75, 'পঁচাত্তর পয়সা মাত্র'],
            'string' => ['246000.25', 'দুই লক্ষ ছেচল্লিশ হাজার টাকা পঁচিশ পয়সা মাত্র'],
            'negative' => [-500, 'ঋণাত্মক পাঁচ শত টাকা মাত্র'],
        ];
    }

    #[DataProvider('amounts')]
    public function test_in_words(int|float|string|null $amount, string $expected): void
    {
        $this->assertSame($expected, Bangla::inWords($amount));
    }

    public function test_too_large_for_words_throws(): void
    {
        $this->expectException(InvalidArgumentException::class);
        Bangla::inWords('98765432109876543210');
    }
}
