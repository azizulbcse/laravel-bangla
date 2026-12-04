<?php

declare(strict_types=1);

namespace FringeByte\Bangla\Tests\Laravel;

use FringeByte\Bangla\BanglaServiceProvider;
use FringeByte\Bangla\Rules\BdMobile;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Validator;
use Orchestra\Testbench\TestCase;

final class LaravelIntegrationTest extends TestCase
{
    protected function getPackageProviders($app): array
    {
        return [BanglaServiceProvider::class];
    }

    public function test_blade_directives(): void
    {
        $this->assertSame('৳ ১৯,৬৪,০০০', Blade::render('@taka($a)', ['a' => 1964000]));
        $this->assertSame('পনেরো হাজার টাকা মাত্র', Blade::render('@takaInWords(15000)'));
        $this->assertSame('২০২৬', Blade::render('@banglaDigits(2026)'));
        $this->assertSame('০৪ ডিসে ২০২৬', Blade::render("@banglaDate('2026-12-04')"));
    }

    public function test_blade_output_is_escaped(): void
    {
        $this->assertSame('M-০০৪&lt;b&gt;', Blade::render('@banglaDigits($v)', ['v' => 'M-004<b>']));
    }

    public function test_string_rule_with_english_message(): void
    {
        $this->assertTrue(Validator::make(['mobile' => '+880 1712-345678'], ['mobile' => 'bd_mobile'])->passes());

        $v = Validator::make(['mobile' => '12345'], ['mobile' => 'required|bd_mobile']);
        $this->assertTrue($v->fails());
        $this->assertSame('The mobile must be a valid Bangladeshi mobile number.', $v->errors()->first('mobile'));
    }

    public function test_rule_object_with_bangla_message(): void
    {
        app()->setLocale('bn');

        $v = Validator::make(['mobile' => 'abc'], ['mobile' => [new BdMobile]], [], ['mobile' => 'মোবাইল']);
        $this->assertTrue($v->fails());
        $this->assertSame('মোবাইল সঠিক বাংলাদেশি মোবাইল নম্বর নয়।', $v->errors()->first('mobile'));

        $this->assertTrue(Validator::make(['mobile' => '০১৭১২৩৪৫৬৭৮'], ['mobile' => [new BdMobile]])->passes());
    }

    public function test_bangla_message_for_string_rule(): void
    {
        app()->setLocale('bn');

        $v = Validator::make(['phone' => '999'], ['phone' => 'bd_mobile'], [], ['phone' => 'ফোন']);
        $this->assertSame('ফোন সঠিক বাংলাদেশি মোবাইল নম্বর নয়।', $v->errors()->first('phone'));
    }

    public function test_non_string_values_fail(): void
    {
        $this->assertTrue(Validator::make(['mobile' => 1712345678], ['mobile' => 'bd_mobile'])->fails());
        $this->assertTrue(Validator::make(['mobile' => ['01712345678']], ['mobile' => [new BdMobile]])->fails());
    }

    public function test_helpers(): void
    {
        $this->assertSame('৳ ২,৪৬,০০০', taka(246000));
        $this->assertSame('২,৪৬,০০০', taka(246000, symbol: false));
        $this->assertSame('এক শত টাকা মাত্র', taka_in_words(100));
        $this->assertSame('২০২৬', bangla_digits(2026));
        $this->assertSame('৪ ডিসেম্বর ২০২৬', bangla_date('2026-12-04', long: true));
    }
}
