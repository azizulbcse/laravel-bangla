<?php

declare(strict_types=1);

namespace FringeByte\Bangla\Tests\Unit;

use FringeByte\Bangla\BdPhone;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class BdPhoneTest extends TestCase
{
    /** @return array<string, array{?string, ?string}> */
    public static function inputs(): array
    {
        return [
            'plain' => ['01712345678', '01712345678'],
            'with +880 and spaces' => ['+880 1712-345678', '01712345678'],
            '880 prefix' => ['8801712345678', '01712345678'],
            '00880 prefix' => ['008801712345678', '01712345678'],
            'without leading zero' => ['1712345678', '01712345678'],
            'dots and brackets' => ['(017) 1234.5678', '01712345678'],
            'Bangla digits' => ['০১৭১২৩৪৫৬৭৮', '01712345678'],
            'every operator prefix' => ['01312345678', '01312345678'],
            'too short' => ['0171234567', null],
            'too long' => ['017123456789', null],
            'landline' => ['029876543', null],
            'invalid prefix 012' => ['01212345678', null],
            'letters' => ['call me', null],
            'empty' => ['', null],
            'null' => [null, null],
        ];
    }

    #[DataProvider('inputs')]
    public function test_normalize(?string $input, ?string $expected): void
    {
        $this->assertSame($expected, BdPhone::normalize($input));
        $this->assertSame($expected !== null, BdPhone::isValid($input));
    }

    public function test_international_and_format(): void
    {
        $this->assertSame('8801712345678', BdPhone::international('01712-345678'));
        $this->assertSame('+8801712345678', BdPhone::international('01712345678', plus: true));
        $this->assertSame('01712-345678', BdPhone::format('+8801712345678'));
        $this->assertSame('০১৭১২-৩৪৫৬৭৮', BdPhone::format('01712345678', bangla: true));
        $this->assertNull(BdPhone::international('123'));
        $this->assertNull(BdPhone::format('123'));
    }

    /** @return array<string, array{string, string}> */
    public static function operators(): array
    {
        return [
            '013' => ['01312345678', 'Grameenphone'],
            '017' => ['01712345678', 'Grameenphone'],
            '014' => ['01412345678', 'Banglalink'],
            '019' => ['01912345678', 'Banglalink'],
            '015' => ['01512345678', 'Teletalk'],
            '016' => ['01612345678', 'Airtel'],
            '018' => ['01812345678', 'Robi'],
        ];
    }

    #[DataProvider('operators')]
    public function test_operator(string $number, string $operator): void
    {
        $this->assertSame($operator, BdPhone::operator($number));
    }

    public function test_operator_of_invalid_number_is_null(): void
    {
        $this->assertNull(BdPhone::operator('12345'));
    }
}
