<?php
/**
 * Theme setup, assets and widget areas.
 *
 * @package Jollity
 */

defined( 'ABSPATH' ) || exit;

if ( ! isset( $content_width ) ) {
	$content_width = 780;
}

add_action( 'after_setup_theme', 'jec_setup' );
/**
 * Theme supports.
 */
function jec_setup() {
	load_theme_textdomain( 'jollity', JEC_DIR . '/languages' );

	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'editor-styles' );
	add_theme_support( 'customize-selective-refresh-widgets' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' ) );
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 120,
			'width'       => 420,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);

	add_editor_style( array( 'assets/css/editor.css' ) );

	register_nav_menus(
		array(
			'primary'  => __( 'Primary menu (header)', 'jollity' ),
			'topbar'   => __( 'Top bar menu', 'jollity' ),
			'footer_1' => __( 'Footer column 1', 'jollity' ),
			'footer_2' => __( 'Footer column 2', 'jollity' ),
			'legal'    => __( 'Footer bottom (legal) menu', 'jollity' ),
		)
	);

	add_image_size( 'jec-card', 720, 480, true );
	add_image_size( 'jec-wide', 1600, 900, true );
	add_image_size( 'jec-square', 600, 600, true );
}

add_action( 'widgets_init', 'jec_widgets_init' );
/**
 * Widget areas.
 */
function jec_widgets_init() {
	$common = array(
		'before_widget' => '<section id="%1$s" class="widget %2$s">',
		'after_widget'  => '</section>',
		'before_title'  => '<h2 class="widget-title">',
		'after_title'   => '</h2>',
	);
	register_sidebar(
		array_merge(
			$common,
			array(
				'name'        => __( 'Blog sidebar', 'jollity' ),
				'id'          => 'sidebar-blog',
				'description' => __( 'Shown beside blog posts and archives.', 'jollity' ),
			)
		)
	);
	register_sidebar(
		array_merge(
			$common,
			array(
				'name'        => __( 'Course sidebar (below enquiry card)', 'jollity' ),
				'id'          => 'sidebar-course',
				'description' => __( 'Shown on single course pages.', 'jollity' ),
			)
		)
	);
	register_sidebar(
		array_merge(
			$common,
			array(
				'name'          => __( 'Footer extra column', 'jollity' ),
				'id'            => 'footer-extra',
				'description'   => __( 'Optional widgets shown in the footer after the menus.', 'jollity' ),
				'before_title'  => '<h2 class="footer-title">',
			)
		)
	);
}

add_action( 'wp_enqueue_scripts', 'jec_enqueue_assets' );
/**
 * Front-end assets.
 */
function jec_enqueue_assets() {
	wp_enqueue_style( 'jec-main', JEC_URI . '/assets/css/main.css', array(), JEC_VERSION );
	wp_add_inline_style( 'jec-main', jec_custom_properties_css() );

	wp_enqueue_script( 'jec-main', JEC_URI . '/assets/js/main.js', array(), JEC_VERSION, array( 'strategy' => 'defer', 'in_footer' => true ) );
	wp_localize_script(
		'jec-main',
		'JEC',
		array(
			'ajaxUrl'  => admin_url( 'admin-ajax.php' ),
			'scene'    => JEC_URI . '/assets/js/scene3d.min.js?ver=' . JEC_VERSION,
			'enable3d' => (bool) jec_mod( 'enable_3d', true ),
			'i18n'     => array(
				'sending' => __( 'Sending…', 'jollity' ),
				'error'   => __( 'Something went wrong. Please call us or try again.', 'jollity' ),
				'close'   => __( 'Close', 'jollity' ),
			),
		)
	);

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}

add_action( 'enqueue_block_assets', 'jec_enqueue_block_assets' );
/**
 * Load the design system inside the (iframed) block editor so server-rendered previews match the site.
 */
function jec_enqueue_block_assets() {
	if ( ! is_admin() ) {
		return;
	}
	wp_enqueue_style( 'jec-main', JEC_URI . '/assets/css/main.css', array(), JEC_VERSION );
	wp_add_inline_style( 'jec-main', jec_custom_properties_css() );
}

add_action( 'wp_head', 'jec_js_class', 0 );
/**
 * Flag JS early so reveal animations never flash.
 */
function jec_js_class() {
	wp_print_inline_script_tag( "document.documentElement.classList.add('js');" );
}

add_action( 'wp_head', 'jec_preload_fonts', 2 );
/**
 * Preload self-hosted fonts.
 */
function jec_preload_fonts() {
	$fonts = array( 'plus-jakarta-sans-latin-wght-normal.woff2', 'inter-latin-wght-normal.woff2' );
	foreach ( $fonts as $font ) {
		printf( '<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n", esc_url( JEC_URI . '/assets/fonts/' . $font ) );
	}
	$theme_color = jec_mod( 'color_primary', '#136469' );
	printf( '<meta name="theme-color" content="%s">' . "\n", esc_attr( $theme_color ) );
}

/**
 * CSS custom properties from the Customizer colours.
 */
function jec_custom_properties_css() {
	$vars = array(
		'--c-primary' => jec_mod( 'color_primary', '#136469' ),
		'--c-accent'  => jec_mod( 'color_accent', '#29B6BF' ),
		'--c-warm'    => jec_mod( 'color_warm', '#F5A524' ),
		'--c-deep'    => jec_mod( 'color_deep', '#06292C' ),
	);
	$css = ':root{';
	foreach ( $vars as $k => $v ) {
		$v = sanitize_hex_color( $v );
		if ( $v ) {
			$css .= $k . ':' . $v . ';';
		}
	}
	return $css . '}';
}

add_filter( 'body_class', 'jec_body_classes' );
/**
 * Body classes.
 *
 * @param array $classes Classes.
 */
function jec_body_classes( $classes ) {
	if ( jec_mod( 'sticky_header', true ) ) {
		$classes[] = 'has-sticky-header';
	}
	if ( jec_mod( 'mobile_bar', true ) ) {
		$classes[] = 'has-mobile-bar';
	}
	if ( is_singular() && jec_hide_banner() ) {
		$classes[] = 'no-page-banner';
	}
	return $classes;
}

add_action( 'pre_get_posts', 'jec_course_queries' );
/**
 * Course archives and course searches: show all, in admin-defined order.
 *
 * @param WP_Query $q Query.
 */
function jec_course_queries( $q ) {
	if ( is_admin() || ! $q->is_main_query() ) {
		return;
	}
	if ( $q->is_tax( 'course_category' ) || ( $q->is_search() && 'jec_course' === $q->get( 'post_type' ) ) ) {
		$q->set( 'posts_per_page', 24 );
		$q->set( 'orderby', array( 'menu_order' => 'ASC', 'title' => 'ASC' ) );
	}
	if ( $q->is_search() && ! $q->get( 'post_type' ) ) {
		$q->set( 'post_type', array( 'jec_course', 'post', 'page' ) );
	}
}

add_filter( 'excerpt_length', fn() => 22 );
add_filter( 'excerpt_more', fn() => '…' );

/* Performance: remove emoji scripts. */
remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
remove_action( 'wp_print_styles', 'print_emoji_styles' );
remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
remove_action( 'admin_print_styles', 'print_emoji_styles' );
remove_action( 'wp_head', 'wp_generator' );

add_filter( 'wp_resource_hints', 'jec_resource_hints', 10, 2 );
/**
 * Preconnect to Google Maps when the map embed is used.
 *
 * @param array  $urls URLs.
 * @param string $relation Relation type.
 */
function jec_resource_hints( $urls, $relation ) {
	if ( 'dns-prefetch' === $relation && jec_mod( 'map_embed' ) ) {
		$urls[] = 'https://www.google.com';
	}
	return $urls;
}
