<?php
/**
 * Search
 *
 * @package EmmaEssentials
 * @since 1.0.0
 */

defined( 'ABSPATH' ) || exit;

/**
 * Keep posts that Yoast SEO marks noindex out of site search.
 *
 * Only runs when Yoast SEO is active, and only on the main front-end search query.
 *
 * @since 1.0.0
 *
 * @param WP_Query $query The query being prepared.
 */
function emma_essentials_exclude_noindex_from_search( $query ) {
	if ( ! defined( 'WPSEO_VERSION' ) || is_admin() || ! $query->is_main_query() || ! $query->is_search() ) {
		return;
	}

	$query->set(
		'meta_query', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query -- Needed to exclude noindex posts; main search query only.
		array(
			'relation' => 'OR',
			array(
				'key'     => '_yoast_wpseo_meta-robots-noindex',
				'value'   => '1',
				'compare' => '!=',
			),
			array(
				'key'     => '_yoast_wpseo_meta-robots-noindex',
				'compare' => 'NOT EXISTS',
			),
		)
	);
}
add_action( 'pre_get_posts', 'emma_essentials_exclude_noindex_from_search' );
