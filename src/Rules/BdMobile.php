<?php

declare(strict_types=1);

namespace FringeByte\Bangla\Rules;

use Closure;
use FringeByte\Bangla\BdPhone;
use Illuminate\Contracts\Validation\ValidationRule;

/**
 * 'mobile' => ['required', new BdMobile]  — or the string form 'bd_mobile'.
 * Accepts every common way of writing the number; store BdPhone::normalize($value).
 */
final class BdMobile implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! is_string($value) || ! BdPhone::isValid($value)) {
            $fail('bangla::validation.bd_mobile')->translate();
        }
    }
}
