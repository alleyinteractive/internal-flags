<?php
/**
 * Plugin Name: Internal Flags
 * Plugin URI: https://github.com/alleyinteractive/internal-flags
 * Description: Use a hidden taxonomy to improve expensive queries.
 * Version: 0.3.0
 * Author: Alley Interactive
 * Author URI: https://alley.com/
 * Requires at least: 6.5
 * Requires PHP: 8.3
 * License: GPL-2.0-or-later
 *
 * Text Domain: internal-flags
 *
 * @package internal-flags
 */

declare(strict_types=1);

namespace Internal_Flags;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Taxonomy name.
 *
 * @var string
 */
const TAXONOMY = 'internal-flags';

/**
 * Register the internal flags taxonomy.
 */
function register_taxonomy(): void {
	\register_taxonomy(
		TAXONOMY,
		\array_keys( \get_post_types() ),
		[
			'public'       => false,
			'rewrite'      => false,
			'show_in_rest' => false,
		]
	);
}
\add_action( 'init', __NAMESPACE__ . '\register_taxonomy' );

/**
 * Set an internal flag for a post.
 *
 * @param string $flag Flag to set.
 * @param int    $post_id Post ID.
 */
function set_flag( string $flag, int $post_id ): bool {
	$term_id = get_flag_term_id( $flag );
	if ( ! $term_id ) {
		return false;
	}

	// Bail if the flag is already set.
	if ( \has_term( $term_id, TAXONOMY, $post_id ) ) {
		return true;
	}

	\wp_set_object_terms( $post_id, $term_id, TAXONOMY, true );
	return true;
}

/**
 * Remove an internal flag for a post.
 *
 * @param string $flag Flag to set.
 * @param int    $post_id Post ID.
 */
function remove_flag( string $flag, int $post_id ): void {
	$term_id = get_flag_term_id( $flag );
	if ( ! $term_id ) {
		return;
	}

	if ( \has_term( $term_id, TAXONOMY, $post_id ) ) {
		\wp_remove_object_terms( $post_id, $term_id, TAXONOMY );
	}
}

/**
 * Check if a post has an internal flag set.
 *
 * @param string $flag Flag to check.
 * @param int    $post_id Post ID.
 */
function has_flag( string $flag, int $post_id ): bool {
	return \has_term( $flag, TAXONOMY, $post_id );
}

/**
 * Retrieve a taxonomy query for posts with a flag.
 *
 * Note: will not create the flag term if the flag doesn't already exist.
 * Flags are only created through `set_flag()`/`remove_flag()`.
 *
 * @param string $flag Flag name.
 * @param bool   $includes Include or does not include posts with the flag.
 * @return array<string, mixed>
 */
function get_flag_tax_query( string $flag, bool $includes = true ): array {
	$term_id = get_flag_term_id( $flag );
	if ( ! $term_id ) {
		return [];
	}

	return [
		'field'            => 'term_id',
		'include_children' => false,
		'operator'         => $includes ? 'IN' : 'NOT IN',
		'taxonomy'         => TAXONOMY,
		'terms'            => $term_id,
	];
}

/**
 * Get the term ID for a flag.
 *
 * @param string $flag Flag name.
 */
function get_flag_term_id( string $flag ): ?int {
	$term = \get_term_by( 'slug', $flag, TAXONOMY );

	if ( ! ( $term instanceof \WP_Term ) ) {
		$term = \wp_insert_term(
			$flag,
			TAXONOMY,
			[
				'slug' => $flag,
			]
		);

		if ( \is_wp_error( $term ) ) {
			return null;
		}

		if ( empty( $term['term_id'] ) ) {
			return null;
		}

		return (int) $term['term_id'];
	}

	return $term->term_id;
}
