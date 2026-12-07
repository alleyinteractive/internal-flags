# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## What this repo is

A small WordPress plugin that registers a hidden `internal-flags` taxonomy so posts can be flagged and queried with a tax query instead of a meta query. All code lives in `internal-flags.php` as namespaced functions under `Internal_Flags\`. It has no runtime Composer dependencies and is consumed by other projects, so the public functions (`set_flag`, `remove_flag`, `has_flag`, `get_flag_tax_query`, `get_flag_term_id`) and the `TAXONOMY` constant are a public API: don't rename or change their signatures without a major version bump.

Its tooling follows [create-wordpress-plugin](https://github.com/alleyinteractive/create-wordpress-plugin); when updating CI or config, compare against that template.

## Commands

```sh
composer test         # lint then phpunit
composer lint         # phpcs + phpstan + rector (dry run)
composer lint:fix     # rector:fix + phpcbf
composer phpunit      # tests only; MANTLE_USE_SQLITE=true to skip MySQL
composer serve        # wp-env start
```

Run a single test: `vendor/bin/phpunit --filter test_setting_flag`.

## Conventions

- PHP 8.3+ (CI tests 8.3 to 8.6), WordPress 6.5+. Strict types, PHPStan level max.
- Coding standard: `alleyinteractive/alley-coding-standards`.
- Tests extend `Internal_Flags\Tests\TestCase` (Mantle Testkit) and live in `tests/Feature/`, PSR-4 autoloaded from `tests/`.
- Node 26 (`.nvmrc`) is only for local tooling such as wp-env and `composer release`.
