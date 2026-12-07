# Internal Flags

[![All Pull Request Tests](https://github.com/alleyinteractive/internal-flags/actions/workflows/all-pr-tests.yml/badge.svg)](https://github.com/alleyinteractive/internal-flags/actions/workflows/all-pr-tests.yml)

Internal Flags registers a hidden taxonomy that lets you set and clear "flags" on posts. Querying a flag runs a taxonomy query instead of a meta query, which is much cheaper on large sites. Flags are never shown to users.

## Requirements

- PHP 8.3+
- WordPress 6.5+

## Installation

Install the plugin with Composer:

```sh
composer require alleyinteractive/internal-flags
```

Or download a release from GitHub and activate it like any other plugin.

## Usage

The taxonomy is registered for every post type that exists when `init` runs. Flags are term slugs, and a flag's term is created the first time the flag is used.

### Set a flag on a post

```php
use function Internal_Flags\set_flag;

set_flag( 'hide-from-archives', $post_id );
```

### Remove a flag from a post

```php
use function Internal_Flags\remove_flag;

remove_flag( 'hide-from-archives', $post_id );
```

### Check whether a post has a flag

```php
use function Internal_Flags\has_flag;

has_flag( 'hide-from-archives', $post_id ); // bool
```

### Query posts with a flag

```php
use function Internal_Flags\get_flag_tax_query;

$posts = new \WP_Query(
	[
		// ...
		'tax_query' => [
			get_flag_tax_query( 'show-on-page' ),
		],
	]
);
```

### Query posts without a flag

Pass `false` as the second argument to exclude posts that have the flag:

```php
use function Internal_Flags\get_flag_tax_query;

$posts = new \WP_Query(
	[
		// ...
		'tax_query' => [
			get_flag_tax_query( 'hide-from-archives', false ),
		],
	]
);
```

## Common use cases

- Hiding posts from archives or search
- Finding posts by an author stored in post meta
- Showing or hiding sponsored posts

## Testing

```sh
composer install
composer test      # phpcs, phpstan, rector, then phpunit
composer phpunit   # tests only
```

Tests use [Mantle Testkit](https://mantle.alley.com/docs/testing/testkit). Set `MANTLE_USE_SQLITE=true` to run them without MySQL.

## Changelog

See [CHANGELOG.md](CHANGELOG.md).

## License

The GNU General Public License (GPL) license. See [LICENSE](LICENSE).
