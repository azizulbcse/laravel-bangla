<?php

declare(strict_types=1);

namespace FringeByte\Bangla;

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Factory as ValidationFactory;
use Illuminate\Validation\Validator;

/**
 * Laravel integration (auto-discovered):
 *   Blade   @taka($amount) · @takaInWords($amount) · @banglaDigits($n) · @banglaDate($date)
 *   Rules   'mobile' => 'bd_mobile'  or  new BdMobile
 */
final class BanglaServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->loadTranslationsFrom(__DIR__.'/../lang', 'bangla');

        if ($this->app->runningInConsole()) {
            $this->publishes([__DIR__.'/../lang' => $this->app->langPath('vendor/bangla')], 'bangla-translations');
        }

        $this->callAfterResolving('blade.compiler', function (): void {
            Blade::directive('taka', fn (string $e): string => "<?php echo e(\\FringeByte\\Bangla\\Bangla::taka({$e})); ?>");
            Blade::directive('takaInWords', fn (string $e): string => "<?php echo e(\\FringeByte\\Bangla\\Bangla::inWords({$e})); ?>");
            Blade::directive('banglaDigits', fn (string $e): string => "<?php echo e(\\FringeByte\\Bangla\\Bangla::digits({$e})); ?>");
            Blade::directive('banglaDate', fn (string $e): string => "<?php echo e(\\FringeByte\\Bangla\\Bangla::date({$e})); ?>");
        });

        $this->callAfterResolving('validator', function (ValidationFactory $validator): void {
            $validator->extend(
                'bd_mobile',
                fn (string $attribute, mixed $value): bool => is_string($value) && BdPhone::isValid($value),
            );
            // the app's own validation.bd_mobile line wins; otherwise use the package's (en / bn)
            $validator->replacer('bd_mobile', fn (string $message, string $attribute, string $rule, array $parameters, Validator $v): string => $message === 'validation.bd_mobile'
                ? self::message($v->getDisplayableAttribute($attribute))
                : $message);
        });
    }

    private static function message(string $attribute): string
    {
        $line = trans('bangla::validation.bd_mobile', ['attribute' => $attribute]);

        return is_string($line) ? $line : 'validation.bd_mobile';
    }
}
