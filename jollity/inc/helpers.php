<?php
/**
 * Generic helpers.
 *
 * @package Jollity
 */

defined( 'ABSPATH' ) || exit;

/**
 * Read a theme mod (all content defaults are empty; values come from the admin).
 *
 * @param string $key     Mod key without the jec_ prefix.
 * @param mixed  $default Default.
 * @return mixed
 */
function jec_mod( $key, $default = '' ) {
	$value = get_theme_mod( 'jec_' . $key, $default );
	return ( '' === $value || null === $value ) ? $default : $value;
}

/**
 * Business name: Customizer value or the site title.
 */
function jec_business_name() {
	return jec_mod( 'biz_name', get_bloginfo( 'name' ) );
}

/**
 * Years since founding.
 */
function jec_years() {
	$founded = (int) jec_mod( 'founded' );
	if ( ! $founded ) {
		return '';
	}
	return (string) max( 1, (int) wp_date( 'Y' ) - $founded );
}

/**
 * Published course count.
 */
function jec_course_count() {
	$counts = wp_count_posts( 'jec_course' );
	return isset( $counts->publish ) ? (int) $counts->publish : 0;
}

/**
 * Replace dynamic tokens such as {years} or {rating} inside editable text.
 *
 * @param string $text Text.
 * @return string
 */
function jec_tokens( $text ) {
	if ( ! is_string( $text ) || false === strpos( $text, '{' ) ) {
		return $text;
	}
	$map = array(
		'{years}'   => jec_years(),
		'{founded}' => jec_mod( 'founded' ),
		'{rating}'  => jec_mod( 'rating' ),
		'{reviews}' => jec_mod( 'review_count' ),
		'{courses}' => (string) jec_course_count(),
		'{city}'    => jec_mod( 'locality' ),
		'{phone}'   => jec_mod( 'phone' ),
		'{name}'    => jec_business_name(),
		'{year}'    => wp_date( 'Y' ),
		'{site}'    => get_bloginfo( 'name' ),
	);
	return strtr( $text, $map );
}

/**
 * Split a textarea value into trimmed, non-empty lines.
 *
 * @param string $text Text.
 * @return string[]
 */
function jec_lines( $text ) {
	if ( is_array( $text ) ) {
		return array_values( array_filter( array_map( 'trim', $text ) ) );
	}
	$lines = preg_split( '/\r\n|\r|\n/', (string) $text );
	return array_values( array_filter( array_map( 'trim', $lines ), 'strlen' ) );
}

/**
 * Telephone href.
 *
 * @param string $phone Phone.
 */
function jec_tel( $phone ) {
	return 'tel:' . preg_replace( '/[^0-9+]/', '', (string) $phone );
}

/**
 * WhatsApp click-to-chat URL.
 *
 * @param string $message Optional prefilled message.
 */
function jec_whatsapp_url( $message = '' ) {
	$number = preg_replace( '/[^0-9]/', '', (string) jec_mod( 'whatsapp', jec_mod( 'phone' ) ) );
	if ( ! $number ) {
		return '';
	}
	$url = 'https://wa.me/' . $number;
	$message = $message ? $message : jec_mod( 'whatsapp_message' );
	if ( $message ) {
		$url .= '?text=' . rawurlencode( jec_tokens( $message ) );
	}
	return $url;
}

/**
 * Allowed inline HTML for editable rich text fields.
 */
function jec_kses_inline() {
	return array(
		'strong' => array(),
		'b'      => array(),
		'em'     => array(),
		'i'      => array(),
		'br'     => array(),
		'span'   => array( 'class' => true ),
		'mark'   => array( 'class' => true ),
		'a'      => array(
			'href'   => true,
			'target' => true,
			'rel'    => true,
			'title'  => true,
		),
	);
}

/**
 * Echo filtered inline text with tokens.
 *
 * @param string $text Text.
 */
function jec_inline( $text ) {
	return wp_kses( jec_tokens( (string) $text ), jec_kses_inline() );
}

/**
 * Paragraph text (textarea) to HTML paragraphs.
 *
 * @param string $text Text.
 */
function jec_paragraphs( $text ) {
	$text = trim( (string) $text );
	if ( '' === $text ) {
		return '';
	}
	return wpautop( wp_kses( jec_tokens( $text ), jec_kses_inline() ) );
}

/**
 * Build an HTML class attribute string.
 *
 * @param array $classes Classes.
 */
function jec_classes( array $classes ) {
	return esc_attr( implode( ' ', array_filter( array_map( 'sanitize_html_class', $classes ) ) ) );
}

/**
 * Plain-text excerpt of a post for meta descriptions.
 *
 * @param WP_Post|int $post   Post.
 * @param int         $length Characters.
 */
function jec_plain_excerpt( $post, $length = 158 ) {
	$post = get_post( $post );
	if ( ! $post ) {
		return '';
	}
	$text = has_excerpt( $post ) ? $post->post_excerpt : $post->post_content;
	$text = wp_strip_all_tags( strip_shortcodes( excerpt_remove_blocks( $text ) ) );
	$text = trim( preg_replace( '/\s+/', ' ', jec_tokens( $text ) ) );
	return jec_truncate( $text, $length );
}

/**
 * Truncate at a word boundary.
 *
 * @param string $text   Text.
 * @param int    $length Length.
 */
function jec_truncate( $text, $length = 158 ) {
	$text = trim( (string) $text );
	if ( mb_strlen( $text ) <= $length ) {
		return $text;
	}
	$cut = mb_substr( $text, 0, $length - 1 );
	$pos = mb_strrpos( $cut, ' ' );
	if ( $pos > $length * 0.6 ) {
		$cut = mb_substr( $cut, 0, $pos );
	}
	return rtrim( $cut, " ,.;:-" ) . '…';
}

/**
 * Image URL helper for a media attribute array { id, url, alt }.
 *
 * @param mixed  $media Media value.
 * @param string $size  Size.
 * @param array  $attr  Attributes.
 */
function jec_media_img( $media, $size = 'large', $attr = array() ) {
	if ( empty( $media ) ) {
		return '';
	}
	$id = is_array( $media ) ? (int) ( $media['id'] ?? 0 ) : (int) $media;
	if ( $id && wp_attachment_is_image( $id ) ) {
		return wp_get_attachment_image( $id, $size, false, array_merge( array( 'loading' => 'lazy', 'decoding' => 'async' ), $attr ) );
	}
	if ( is_array( $media ) && ! empty( $media['url'] ) ) {
		return sprintf(
			'<img src="%s" alt="%s" loading="lazy" decoding="async"%s>',
			esc_url( $media['url'] ),
			esc_attr( $media['alt'] ?? '' ),
			isset( $attr['class'] ) ? ' class="' . esc_attr( $attr['class'] ) . '"' : ''
		);
	}
	return '';
}

/**
 * Is a supported third-party SEO plugin active?
 */
function jec_external_seo_active() {
	$active = defined( 'WPSEO_VERSION' ) || defined( 'RANK_MATH_VERSION' ) || defined( 'AIOSEO_VERSION' ) || defined( 'SEOPRESS_VERSION' ) || defined( 'THE_SEO_FRAMEWORK_VERSION' );
	return (bool) apply_filters( 'jec_external_seo_active', $active );
}

/**
 * Post title as plain text (entities decoded) for llms.txt, schema and other non-HTML output.
 *
 * @param int|WP_Post $post Post.
 */
function jec_plain_title( $post ) {
	return html_entity_decode( wp_strip_all_tags( get_the_title( $post ) ), ENT_QUOTES | ENT_HTML5, 'UTF-8' );
}
