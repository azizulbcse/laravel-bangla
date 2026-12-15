# Changelog

All notable changes to this package are documented here. The format follows [Keep a Changelog](https://keepachangelog.com/en/1.1.0/) and the package uses [Semantic Versioning](https://semver.org/).

## [1.0.2] - 2026-12-15

### Changed
- Repository maintenance release. No code changes from 1.0.1.

## [1.0.1] - 2026-12-04

### Changed
- Supported Laravel versions are now 12 and 13. Laravel 11 no longer receives security fixes, and Composer refuses to install it by default.

## [1.0.0] - 2026-12-04

### Added
- `Bangla::taka()` and `Bangla::number()` — lakh/crore grouping, Bangla or English digits, half-up rounding, precise string amounts.
- `Bangla::inWords()` and `Bangla::words()` — amounts and numbers in Bangla words (কোটি, লক্ষ, হাজার, শত; পয়সা).
- `Bangla::digits()` and `Bangla::toEnglishDigits()`.
- `Bangla::date()`, `dateTime()`, `dayName()`, `monthName()`, `monthRange()` and `ago()`.
- `BdPhone::normalize()`, `isValid()`, `international()`, `format()` and `operator()`.
- Laravel: auto-discovered service provider, Blade directives (`@taka`, `@takaInWords`, `@banglaDigits`, `@banglaDate`), the `bd_mobile` rule and `BdMobile` rule object with English and Bangla messages, and helper functions.

[1.0.2]: https://github.com/azizulbcse/laravel-bangla/compare/v1.0.1...v1.0.2
[1.0.1]: https://github.com/azizulbcse/laravel-bangla/compare/v1.0.0...v1.0.1
[1.0.0]: https://github.com/azizulbcse/laravel-bangla/releases/tag/v1.0.0
