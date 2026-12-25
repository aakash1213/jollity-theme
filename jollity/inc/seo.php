<?php
/**
 * Built-in SEO: titles, meta descriptions, robots, canonical, Open Graph, Twitter cards,
 * geo tags and verification codes. Steps aside when a dedicated SEO plugin is active.
 *
 * @package Jollity
 */

defined( 'ABSPATH' ) || exit;

/**
 * Is the theme's meta output enabled?
 */
function jec_seo_enabled() {
	return (bool) jec_mod( 'seo_enable', true ) && ! jec_external_seo_active();
}

/**
 * The post used for meta on singular views (or the static front/blog page).
 */
function jec_seo_post() {
	if ( is_singular() ) {
		return get_post();
	}
	if ( is_home() && get_option( 'page_for_posts' ) ) {
		return get_post( (int) get_option( 'page_for_posts' ) );
	}
	return null;
}

/**
 * SEO title (without site name suffix logic — WordPress adds the separator/site name).
 */
function jec_seo_title_raw() {
	$post = jec_seo_post();
	if ( is_front_page() && jec_mod( 'home_title' ) ) {
		return jec_tokens( jec_mod( 'home_title' ) );
	}
	if ( $post ) {
		$custom = get_post_meta( $post->ID, '_jec_seo_title', true );
		if ( $custom ) {
			return jec_tokens( $custom );
		}
	}
	return '';
}

add_filter( 'pre_get_document_title', 'jec_filter_document_title', 20 );
/**
 * Use the custom SEO title when set.
 *
 * @param string $title Title.
 */
function jec_filter_document_title( $title ) {
	if ( ! jec_seo_enabled() ) {
		return $title;
	}
	$custom = jec_seo_title_raw();
	return $custom ? $custom : $title;
}

add_filter( 'document_title_separator', fn( $sep ) => jec_mod( 'title_sep' ) ? jec_mod( 'title_sep' ) : '|' );

/**
 * Meta description for the current view.
 */
function jec_meta_description() {
	if ( is_front_page() && jec_mod( 'home_description' ) ) {
		return jec_tokens( jec_mod( 'home_description' ) );
	}
	$post = jec_seo_post();
	if ( $post ) {
		$custom = get_post_meta( $post->ID, '_jec_seo_desc', true );
		return $custom ? jec_tokens( $custom ) : jec_plain_excerpt( $post, 158 );
	}
	if ( is_tax() || is_category() || is_tag() ) {
		$desc = wp_strip_all_tags( term_description() );
		if ( $desc ) {
			return jec_truncate( $desc, 158 );
		}
	}
	if ( is_search() ) {
		/* translators: %s query */
		return sprintf( __( 'Search results for “%s”.', 'jollity' ), get_search_query() );
	}
	return jec_truncate( jec_tokens( jec_mod( 'biz_description', get_bloginfo( 'description' ) ) ), 158 );
}

/**
 * Canonical URL for the current view.
 */
function jec_canonical_url() {
	if ( is_404() || is_search() ) {
		return '';
	}
	if ( is_front_page() ) {
		return home_url( '/' );
	}
	if ( is_singular() ) {
		return wp_get_canonical_url();
	}
	$paged = max( 1, (int) get_query_var( 'paged' ) );
	$url   = '';
	if ( is_home() ) {
		$url = get_option( 'page_for_posts' ) ? get_permalink( (int) get_option( 'page_for_posts' ) ) : home_url( '/' );
	} elseif ( is_tax() || is_category() || is_tag() ) {
		$url = get_term_link( get_queried_object() );
	} elseif ( is_author() ) {
		$url = get_author_posts_url( get_queried_object_id() );
	}
	if ( $url && ! is_wp_error( $url ) && $paged > 1 ) {
		$url = trailingslashit( $url ) . 'page/' . $paged . '/';
	}
	return is_wp_error( $url ) ? '' : $url;
}

/**
 * Social image for the current view: [ url, width, height, alt ].
 */
function jec_social_image() {
	$post = jec_seo_post();
	$id   = 0;
	if ( $post ) {
		$id = (int) get_post_meta( $post->ID, '_jec_og_image', true );
		if ( ! $id && has_post_thumbnail( $post ) ) {
			$id = get_post_thumbnail_id( $post );
		}
	}
	if ( ! $id ) {
		$id = (int) jec_mod( 'og_image' );
	}
	if ( ! $id && has_custom_logo() ) {
		$id = (int) get_theme_mod( 'custom_logo' );
	}
	if ( ! $id ) {
		return null;
	}
	$src = wp_get_attachment_image_src( $id, 'full' );
	if ( ! $src ) {
		return null;
	}
	$alt = get_post_meta( $id, '_wp_attachment_image_alt', true );
	return array( $src[0], (int) $src[1], (int) $src[2], $alt ? $alt : get_bloginfo( 'name' ) );
}

add_filter( 'wp_robots', 'jec_robots' );
/**
 * Robots directives.
 *
 * @param array $robots Robots.
 */
function jec_robots( $robots ) {
	if ( ! jec_seo_enabled() ) {
		return $robots;
	}
	$post = jec_seo_post();
	if ( ( $post && get_post_meta( $post->ID, '_jec_noindex', true ) ) || is_search() || is_404() ) {
		$robots['noindex'] = true;
		$robots['follow']  = true;
		return $robots;
	}
	$robots['max-image-preview'] = 'large';
	$robots['max-snippet']       = '-1';
	$robots['max-video-preview'] = '-1';
	return $robots;
}

add_action( 'wp', 'jec_maybe_remove_core_canonical' );
/**
 * We print our own canonical on every view.
 */
function jec_maybe_remove_core_canonical() {
	if ( jec_seo_enabled() ) {
		remove_action( 'wp_head', 'rel_canonical' );
	}
}

add_action( 'wp_head', 'jec_print_meta_tags', 1 );
/**
 * Print meta tags.
 */
function jec_print_meta_tags() {
	if ( ! jec_seo_enabled() ) {
		return;
	}
	$title     = wp_get_document_title();
	$desc      = jec_meta_description();
	$canonical = jec_canonical_url();
	$image     = jec_social_image();
	$post      = jec_seo_post();
	$is_post   = is_singular( array( 'post' ) );

	$tags = array();
	if ( $desc ) {
		$tags[] = array( 'name', 'description', $desc );
	}
	if ( $canonical ) {
		printf( '<link rel="canonical" href="%s">' . "\n", esc_url( $canonical ) );
	}

	// Open Graph.
	$tags[] = array( 'property', 'og:locale', str_replace( '-', '_', get_bloginfo( 'language' ) ) );
	$tags[] = array( 'property', 'og:type', $is_post ? 'article' : 'website' );
	$tags[] = array( 'property', 'og:site_name', get_bloginfo( 'name' ) );
	$tags[] = array( 'property', 'og:title', $title );
	if ( $desc ) {
		$tags[] = array( 'property', 'og:description', $desc );
	}
	$tags[] = array( 'property', 'og:url', $canonical ? $canonical : home_url( add_query_arg( array() ) ) );
	if ( $image ) {
		$tags[] = array( 'property', 'og:image', $image[0] );
		$tags[] = array( 'property', 'og:image:secure_url', $image[0] );
		$tags[] = array( 'property', 'og:image:width', (string) $image[1] );
		$tags[] = array( 'property', 'og:image:height', (string) $image[2] );
		$tags[] = array( 'property', 'og:image:alt', $image[3] );
	}
	if ( $is_post && $post ) {
		$tags[] = array( 'property', 'article:published_time', get_the_date( 'c', $post ) );
		$tags[] = array( 'property', 'article:modified_time', get_the_modified_date( 'c', $post ) );
		$cats   = get_the_category( $post->ID );
		if ( $cats ) {
			$tags[] = array( 'property', 'article:section', $cats[0]->name );
		}
	}
	if ( $post ) {
		$tags[] = array( 'property', 'og:updated_time', get_the_modified_date( 'c', $post ) );
	}

	// Twitter.
	$tags[] = array( 'name', 'twitter:card', $image ? 'summary_large_image' : 'summary' );
	$tags[] = array( 'name', 'twitter:title', $title );
	if ( $desc ) {
		$tags[] = array( 'name', 'twitter:description', $desc );
	}
	if ( $image ) {
		$tags[] = array( 'name', 'twitter:image', $image[0] );
		$tags[] = array( 'name', 'twitter:image:alt', $image[3] );
	}
	if ( jec_mod( 'twitter_handle' ) ) {
		$tags[] = array( 'name', 'twitter:site', jec_mod( 'twitter_handle' ) );
	}

	// Local geo tags.
	if ( jec_mod( 'region_code' ) ) {
		$tags[] = array( 'name', 'geo.region', jec_mod( 'region_code' ) );
	}
	if ( jec_mod( 'locality' ) ) {
		$tags[] = array( 'name', 'geo.placename', jec_mod( 'locality' ) );
	}
	if ( jec_mod( 'lat' ) && jec_mod( 'lng' ) ) {
		$tags[] = array( 'name', 'geo.position', jec_mod( 'lat' ) . ';' . jec_mod( 'lng' ) );
		$tags[] = array( 'name', 'ICBM', jec_mod( 'lat' ) . ', ' . jec_mod( 'lng' ) );
	}

	// Verification.
	if ( jec_mod( 'verify_google' ) ) {
		$tags[] = array( 'name', 'google-site-verification', jec_mod( 'verify_google' ) );
	}
	if ( jec_mod( 'verify_bing' ) ) {
		$tags[] = array( 'name', 'msvalidate.01', jec_mod( 'verify_bing' ) );
	}

	foreach ( $tags as $t ) {
		printf( '<meta %1$s="%2$s" content="%3$s">' . "\n", esc_attr( $t[0] ), esc_attr( $t[1] ), esc_attr( wp_strip_all_tags( (string) $t[2] ) ) );
	}

	if ( jec_mod( 'llms_enable', true ) ) {
		printf( '<link rel="alternate" type="text/markdown" title="llms.txt" href="%s">' . "\n", esc_url( home_url( '/llms.txt' ) ) );
	}
}

add_filter( 'robots_txt', 'jec_robots_txt', 10, 2 );
/**
 * Point crawlers and AI agents at the sitemap and llms.txt.
 *
 * @param string $output Output.
 * @param bool   $public Public.
 */
function jec_robots_txt( $output, $public ) {
	if ( ! $public ) {
		return $output;
	}
	// Keep the extra rules inside the "User-agent: *" group (before any Sitemap line).
	$rules = "Disallow: /?s=\nDisallow: /search/\n";
	if ( false !== strpos( $output, "Allow: /wp-admin/admin-ajax.php\n" ) ) {
		$output = str_replace( "Allow: /wp-admin/admin-ajax.php\n", "Allow: /wp-admin/admin-ajax.php\n" . $rules, $output );
	} else {
		$output .= "\nUser-agent: *\n" . $rules;
	}
	if ( jec_mod( 'llms_enable', true ) ) {
		$output .= '# AI assistants: ' . home_url( '/llms.txt' ) . "\n";
	}
	return $output;
}

add_filter( 'wp_sitemaps_post_types', 'jec_sitemap_post_types' );
/**
 * Keep private helper types out of the sitemap.
 *
 * @param array $types Types.
 */
function jec_sitemap_post_types( $types ) {
	unset( $types['jec_testimonial'], $types['jec_faq'], $types['jec_faculty'], $types['jec_inquiry'] );
	return $types;
}

add_filter( 'wp_sitemaps_posts_query_args', 'jec_sitemap_exclude_noindex', 10, 2 );
/**
 * Exclude noindex posts from sitemaps.
 *
 * @param array  $args Args.
 * @param string $type Post type.
 */
function jec_sitemap_exclude_noindex( $args, $type ) {
	$args['meta_query'] = array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query
		array(
			'key'     => '_jec_noindex',
			'compare' => 'NOT EXISTS',
		),
	);
	return $args;
}

add_filter( 'wp_sitemaps_add_provider', 'jec_sitemap_providers', 10, 2 );
/**
 * Remove the users sitemap (thin content).
 *
 * @param mixed  $provider Provider.
 * @param string $name     Name.
 */
function jec_sitemap_providers( $provider, $name ) {
	return 'users' === $name ? false : $provider;
}

add_filter( 'wp_sitemaps_taxonomies', fn( $t ) => array_diff_key( $t, array( 'faq_group' => 1, 'post_format' => 1 ) ) );
