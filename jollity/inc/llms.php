<?php
/**
 * /llms.txt — a Markdown summary of the institute for AI assistants (GEO).
 * Generated live from the Customizer, pages, courses and FAQs.
 *
 * @package Jollity
 */

defined( 'ABSPATH' ) || exit;

add_action( 'init', 'jec_llms_rewrite' );
/**
 * Rewrite rule.
 */
function jec_llms_rewrite() {
	add_rewrite_rule( '^llms\.txt$', 'index.php?jec_llms=1', 'top' );
}

add_filter( 'query_vars', fn( $v ) => array_merge( $v, array( 'jec_llms' ) ) );

add_action( 'after_switch_theme', 'jec_flush_rewrites' );
/**
 * Flush rewrites on activation.
 */
function jec_flush_rewrites() {
	jec_register_content_types();
	jec_llms_rewrite();
	flush_rewrite_rules();
}

add_action( 'template_redirect', 'jec_llms_output', 0 );
/**
 * Output llms.txt.
 */
function jec_llms_output() {
	if ( ! get_query_var( 'jec_llms' ) ) {
		return;
	}
	if ( ! jec_mod( 'llms_enable', true ) ) {
		status_header( 404 );
		exit;
	}
	header( 'Content-Type: text/markdown; charset=utf-8' );
	header( 'X-Robots-Tag: noindex' );
	echo jec_llms_build(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Plain text.
	exit;
}

/**
 * Build the Markdown.
 */
function jec_llms_build() {
	$clean = fn( $s ) => trim( preg_replace( '/\s+/', ' ', wp_strip_all_tags( jec_tokens( (string) $s ) ) ) );
	$out   = '# ' . jec_business_name() . "\n\n";
	$sum   = jec_mod( 'llms_summary', jec_mod( 'biz_description', get_bloginfo( 'description' ) ) );
	if ( $sum ) {
		$out .= '> ' . $clean( $sum ) . "\n\n";
	}

	$facts = jec_business_facts();
	if ( $facts ) {
		$out .= "## Key facts\n\n";
		foreach ( $facts as $f ) {
			$out .= '- **' . $f['label'] . ':** ' . $clean( $f['value'] ) . "\n";
		}
		if ( jec_mod( 'email' ) ) {
			$out .= '- **Email:** ' . jec_mod( 'email' ) . "\n";
		}
		if ( jec_mod( 'gbp_url' ) ) {
			$out .= '- **Google Maps:** ' . jec_mod( 'gbp_url' ) . "\n";
		}
		$out .= '- **Website:** ' . home_url( '/' ) . "\n\n";
	}

	$courses = get_posts(
		array(
			'post_type'      => 'jec_course',
			'posts_per_page' => -1,
			'orderby'        => array( 'menu_order' => 'ASC', 'title' => 'ASC' ),
		)
	);
	if ( $courses ) {
		$out .= "## Courses\n\n";
		foreach ( $courses as $c ) {
			$meta = array_filter( array( jec_meta( 'duration', $c->ID ), jec_meta( 'level', $c->ID ), jec_meta( 'certificate', $c->ID ) ) );
			$out .= '- [' . jec_plain_title( $c ) . '](' . get_permalink( $c ) . ')';
			$out .= $meta ? ' (' . implode( '; ', $meta ) . ')' : '';
			$out .= ': ' . jec_plain_excerpt( $c, 200 ) . "\n";
		}
		$out .= "\n";
	}

	$pages = get_pages( array( 'sort_column' => 'menu_order' ) );
	if ( $pages ) {
		$out .= "## Pages\n\n";
		foreach ( $pages as $p ) {
			if ( get_post_meta( $p->ID, '_jec_noindex', true ) ) {
				continue;
			}
			$out .= '- [' . jec_plain_title( $p ) . '](' . get_permalink( $p ) . '): ' . jec_plain_excerpt( $p, 160 ) . "\n";
		}
		$out .= "\n";
	}

	$posts = get_posts( array( 'posts_per_page' => 10 ) );
	if ( $posts ) {
		$out .= "## Articles\n\n";
		foreach ( $posts as $p ) {
			$out .= '- [' . jec_plain_title( $p ) . '](' . get_permalink( $p ) . '): ' . jec_plain_excerpt( $p, 160 ) . "\n";
		}
		$out .= "\n";
	}

	$faqs = get_posts(
		array(
			'post_type'      => 'jec_faq',
			'posts_per_page' => 40,
			'orderby'        => array( 'menu_order' => 'ASC', 'date' => 'ASC' ),
		)
	);
	if ( $faqs ) {
		$out .= "## Frequently asked questions\n\n";
		foreach ( $faqs as $f ) {
			$out .= '### ' . $clean( jec_plain_title( $f ) ) . "\n" . $clean( $f->post_content ) . "\n\n";
		}
	}

	return apply_filters( 'jec_llms_txt', $out );
}
