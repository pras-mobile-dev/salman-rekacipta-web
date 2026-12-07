<?php
/**
 * Salman Engineering child theme bootstrap.
 *
 * @package SalmanEngineering
 */

declare( strict_types=1 );

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'SALMAN_ENG_VERSION', '0.1.4' );
define( 'SALMAN_ENG_DIR', get_stylesheet_directory() );
define( 'SALMAN_ENG_URI', get_stylesheet_directory_uri() );

/**
 * Enqueue the parent stylesheet, then our tokens, then our components.
 *
 * Order matters: Kadence's own CSS must land first so our token overrides win
 * without needing !important everywhere.
 */
function salman_eng_enqueue_assets(): void {
	$parent_handle = 'kadence-global';

	// Tokens: colours, type scale, spacing, radii. Must load before components.
	wp_enqueue_style(
		'salman-eng-tokens',
		SALMAN_ENG_URI . '/assets/css/tokens.css',
		array( $parent_handle ),
		SALMAN_ENG_VERSION
	);

	// Components: the actual page sections.
	wp_enqueue_style(
		'salman-eng-components',
		SALMAN_ENG_URI . '/assets/css/components.css',
		array( 'salman-eng-tokens' ),
		SALMAN_ENG_VERSION
	);

	// Manrope + Inter. Self-host these before production launch — see docs/.
	wp_enqueue_style(
		'salman-eng-fonts',
		'https://fonts.googleapis.com/css2?family=Manrope:wght@600;700;800&family=Inter:wght@400;500;600;700&display=swap',
		array(),
		null // phpcs:ignore WordPress.WP.EnqueuedResourceParameters.MissingVersion -- Google Fonts manages its own cache.
	);

	// Scroll fade-in. Kept tiny and dependency-free on purpose.
	wp_enqueue_script(
		'salman-eng-reveal',
		SALMAN_ENG_URI . '/assets/js/reveal.js',
		array(),
		SALMAN_ENG_VERSION,
		true
	);
}
add_action( 'wp_enqueue_scripts', 'salman_eng_enqueue_assets', 20 );

/**
 * Load the parent stylesheet.
 *
 * Kadence already enqueues its own styles, but registering the dependency
 * explicitly keeps the cascade predictable if Kadence changes its handle.
 */
function salman_eng_parent_style(): void {
	wp_enqueue_style(
		'salman-eng-parent',
		get_template_directory_uri() . '/style.css',
		array(),
		wp_get_theme( get_template() )->get( 'Version' )
	);
}
add_action( 'wp_enqueue_scripts', 'salman_eng_parent_style', 5 );

/**
 * Switch pages to Kadence's full-width, no-title layout.
 *
 * Two problems this solves, both discovered by rendering a real page:
 *
 * 1. Kadence wraps post content in a constrained container, so our navy hero
 *    and CTA band were boxed inside a white column instead of running
 *    edge-to-edge. The design calls for full-bleed dark bands.
 *
 * 2. Kadence prints the page title in its own header, and our hero prints the
 *    real title again — producing a duplicated heading.
 *
 * We force these per-page rather than asking the client to remember a setting,
 * so every new page is correct by default.
 */
function salman_eng_force_page_layout( $value, $post_id, $meta_key ) {
	if ( '_kad_post_layout' === $meta_key ) {
		return 'fullwidth';
	}

	if ( '_kad_post_title' === $meta_key ) {
		// 'hide' removes Kadence's title block. Our hero supplies the H1.
		return 'hide';
	}

	if ( '_kad_post_content_style' === $meta_key ) {
		return 'unboxed';
	}

	if ( '_kad_post_vertical_padding' === $meta_key ) {
		return 'hide';
	}

	return $value;
}
add_filter( 'get_post_metadata', 'salman_eng_force_page_layout', 10, 3 );

/**
 * Register the block patterns used by the page templates.
 *
 * Why explicit registration instead of the automatic `patterns/` folder
 * discovery: WordPress only auto-scans that folder for BLOCK themes.
 * Kadence is a classic theme, so `wp_is_block_theme()` returns false and the
 * folder is silently ignored — the patterns simply never appear, with no error.
 *
 * Registering them by hand also lets us control the order they appear in the
 * inserter, which matters because the client will browse this list.
 */
function salman_eng_register_patterns(): void {
	if ( ! function_exists( 'register_block_pattern' ) ) {
		return;
	}

	// The category the patterns are filed under in the inserter. Without it the
	// patterns still work but are harder for the client to find.
	if ( function_exists( 'register_block_pattern_category' ) ) {
		register_block_pattern_category(
			'salman-engineering',
			array(
				'label'       => __( 'Salman Engineering sections', 'salman-engineering' ),
				'description' => __( 'Page sections for the engineering company profile.', 'salman-engineering' ),
			)
		);
	}

	$pattern_dir = SALMAN_ENG_DIR . '/patterns/';

	// Order here is the order the client sees in the pattern inserter.
	// Grouped roughly by where the section appears on a page.
	$patterns = array(
		'home-hero'          => __( 'Home hero', 'salman-engineering' ),
		'trust-bar'          => __( 'Trust bar — statistics', 'salman-engineering' ),
		'home-about'         => __( 'Home company snapshot', 'salman-engineering' ),
		'home-capabilities'  => __( 'Home core capabilities', 'salman-engineering' ),
		'home-projects'      => __( 'Home featured projects', 'salman-engineering' ),
		'home-clients'       => __( 'Home clients and partners', 'salman-engineering' ),
		'about-vision'       => __( 'About summary + vision & mission', 'salman-engineering' ),
		'interior-hero'      => __( 'Interior hero with breadcrumb', 'salman-engineering' ),
		'service-overview'   => __( 'Service overview + data card', 'salman-engineering' ),
		'services-index'     => __( 'Services index — nine cards', 'salman-engineering' ),
		'scope-cards'        => __( 'Scope of work — six cards', 'salman-engineering' ),
		'methodology-steps'  => __( 'Methodology — four steps', 'salman-engineering' ),
		'projects-grid'      => __( 'Projects grid', 'salman-engineering' ),
		'projects-table'     => __( 'Projects table — full track record', 'salman-engineering' ),
		'related-services'   => __( 'Related services', 'salman-engineering' ),
		'contact-details'    => __( 'Contact details + map', 'salman-engineering' ),
		'cta-band'           => __( 'CTA band', 'salman-engineering' ),
		'certifications-list' => __( 'Certifications and registration', 'salman-engineering' ),
		'site-footer'        => __( 'Site footer', 'salman-engineering' ),
	);

	// Variable names here are deliberately verbose and prefixed. The pattern
	// files are `include`d below, and they run their own foreach loops — an
	// earlier version used `$slug`, which a pattern's own loop overwrote,
	// causing patterns to register under numeric names like "11".
	foreach ( $patterns as $salman_pattern_slug => $salman_pattern_title ) {
		$salman_pattern_file = $pattern_dir . $salman_pattern_slug . '.php';

		if ( ! is_readable( $salman_pattern_file ) ) {
			continue;
		}

		// The pattern file is a PHP template that outputs block markup.
		// Output buffering lets us keep the markup readable in the file
		// (loops for repeated cards, proper indentation) instead of one long
		// escaped string.
		ob_start();
		include $salman_pattern_file;
		$salman_pattern_content = ob_get_clean();

		if ( ! $salman_pattern_content ) {
			continue;
		}

		register_block_pattern(
			'salman-engineering/' . $salman_pattern_slug,
			array(
				'title'       => $salman_pattern_title,
				'description' => __( 'Section pattern for the engineering company profile.', 'salman-engineering' ),
				'categories'  => array( 'salman-engineering' ),
				'content'     => $salman_pattern_content,
			)
		);
	}
}
add_action( 'init', 'salman_eng_register_patterns' );

/**
 * Flush rewrite rules once after activation.
 *
 * HISTORY — why the custom post types were removed (2026-12-01):
 *
 * This theme originally registered `service` and `project` custom post types,
 * with the service CPT using the rewrite slug `services`. That collided with
 * the ordinary "Services" page at /services/, and the CPT's rewrite rule
 * `services/([^/]+)` hijacked every nested service URL. The result was that
 * /services/feasibility-study/ resolved to the CPT rewrite instead of the
 * page, and once the CPT entries were deleted the URLs returned 404.
 *
 * Service and project pages are now ordinary child pages:
 *   /services/                        (parent)
 *   /services/feasibility-study/      (child)
 *
 * This is simpler for the client — everything is edited under Pages — and it
 * removes the URL collision entirely. Nine services with a shared structure
 * are handled by the block patterns, not by a post type.
 */
function salman_eng_flush_rewrites(): void {
	flush_rewrite_rules();
}
add_action( 'after_switch_theme', 'salman_eng_flush_rewrites' );

/**
 * Flush rewrite rules once on demand, then forget the flag.
 *
 * Needed because changing a page's parent alters its URL, and WordPress does
 * not regenerate rules automatically when that happens via wp_insert_post().
 * Visiting any admin page triggers this.
 */
function salman_eng_maybe_flush_rewrites(): void {
	if ( ! get_option( 'salman_eng_needs_flush' ) ) {
		return;
	}

	flush_rewrite_rules();
	delete_option( 'salman_eng_needs_flush' );
}
add_action( 'admin_init', 'salman_eng_maybe_flush_rewrites' );

/**
 * Remove Kadence's own footer.
 *
 * Every page built from our patterns already ends with the `site-footer`
 * pattern. Kadence additionally renders its own footer element
 * (id="colophon", class="site-footer"), which would give every page two
 * footers stacked on top of each other.
 *
 * Unhooking the action is cleaner than hiding it with CSS: nothing is
 * rendered, so there is no empty landmark for screen readers to announce.
 */
function salman_eng_remove_kadence_footer(): void {
	// Verified against kadence/footer.php, which documents:
	//   @hooked Kadence/footer_markup - 10
	remove_action( 'kadence_footer', 'Kadence\footer_markup', 10 );
}
add_action( 'after_setup_theme', 'salman_eng_remove_kadence_footer', 99 );

/**
 * Output the SALMAN Solusi Rekacipta SSR monogram as site favicon / tab icon.
 */
function salman_eng_favicon_links(): void {
	$base = SALMAN_ENG_URI . '/assets/img';
	echo '<link rel="icon" href="' . esc_url( $base . '/favicon.ico' ) . '" sizes="any">' . "\n";
	echo '<link rel="icon" type="image/png" sizes="32x32" href="' . esc_url( $base . '/favicon-32.png' ) . '">' . "\n";
	echo '<link rel="icon" type="image/png" sizes="192x192" href="' . esc_url( $base . '/favicon-192.png' ) . '">' . "\n";
	echo '<link rel="apple-touch-icon" sizes="180x180" href="' . esc_url( $base . '/apple-touch-icon.png' ) . '">' . "\n";
}
add_action( 'wp_head', 'salman_eng_favicon_links', 5 );

add_filter(
	'get_site_icon_url',
	function ( $url, $size ) {
		if ( (int) $size <= 32 ) {
			return SALMAN_ENG_URI . '/assets/img/favicon-32.png';
		}
		return SALMAN_ENG_URI . '/assets/img/favicon-192.png';
	},
	10,
	2
);

/**
 * Format document <title> concisely: "<Page/Focus> - PT. Salman Solusi Rekacipta".
 */
add_filter(
	'document_title_separator',
	function () {
		return '-';
	}
);

add_filter(
	'document_title_parts',
	function ( array $parts ) {
		$brand = 'PT. Salman Solusi Rekacipta';
		if ( is_front_page() ) {
			return array(
				'title' => 'Engineering & Consulting',
				'site'  => $brand,
			);
		}
		$parts['site'] = $brand;
		unset( $parts['tagline'] );
		return $parts;
	}
);
