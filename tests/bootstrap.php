<?php
/**
 * Internal Flags Tests: Bootstrap
 *
 * @package internal-flags
 */

declare(strict_types=1);

/**
 * Visit {@see https://mantle.alley.com/testing/test-framework.html} to learn more.
 */
\Mantle\Testing\manager()
	->loaded( fn () => require_once __DIR__ . '/../internal-flags.php' )
	->install();
