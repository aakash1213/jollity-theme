<?php
/**
 * Custom post types and taxonomies.
 *
 * @package Jollity
 */

defined( 'ABSPATH' ) || exit;

add_action( 'init', 'jec_register_content_types' );
/**
 * Register courses, testimonials, FAQs, faculty and enquiries.
 */
function jec_register_content_types() {
	register_post_type(
		'jec_course',
		array(
			'labels'        => array(
				'name'               => __( 'Courses', 'jollity' ),
				'singular_name'      => __( 'Course', 'jollity' ),
				'add_new_item'       => __( 'Add new course', 'jollity' ),
				'edit_item'          => __( 'Edit course', 'jollity' ),
				'all_items'          => __( 'All courses', 'jollity' ),
				'search_items'       => __( 'Search courses', 'jollity' ),
				'not_found'          => __( 'No courses found.', 'jollity' ),
				'featured_image'     => __( 'Course image', 'jollity' ),
				'set_featured_image' => __( 'Set course image', 'jollity' ),
			),
			'public'        => true,
			'show_in_rest'  => true,
			'menu_icon'     => 'dashicons-welcome-learn-more',
			'menu_position' => 20,
			'has_archive'   => false,
			'rewrite'       => array( 'slug' => 'course', 'with_front' => false ),
			'supports'      => array( 'title', 'editor', 'excerpt', 'thumbnail', 'page-attributes', 'revisions', 'custom-fields' ),
		)
	);

	register_taxonomy(
		'course_category',
		'jec_course',
		array(
			'labels'            => array(
				'name'          => __( 'Course categories', 'jollity' ),
				'singular_name' => __( 'Course category', 'jollity' ),
				'add_new_item'  => __( 'Add new course category', 'jollity' ),
			),
			'hierarchical'      => true,
			'public'            => true,
			'show_in_rest'      => true,
			'show_admin_column' => true,
			'rewrite'           => array( 'slug' => 'courses-in', 'with_front' => false ),
		)
	);

	register_post_type(
		'jec_testimonial',
		array(
			'labels'              => array(
				'name'          => __( 'Testimonials', 'jollity' ),
				'singular_name' => __( 'Testimonial', 'jollity' ),
				'add_new_item'  => __( 'Add new testimonial', 'jollity' ),
				'edit_item'     => __( 'Edit testimonial', 'jollity' ),
			),
			'public'              => false,
			'show_ui'             => true,
			'show_in_rest'        => true,
			'menu_icon'           => 'dashicons-format-quote',
			'menu_position'       => 21,
			'supports'            => array( 'title', 'editor', 'thumbnail', 'page-attributes' ),
			'exclude_from_search' => true,
		)
	);

	register_post_type(
		'jec_faq',
		array(
			'labels'              => array(
				'name'          => __( 'FAQs', 'jollity' ),
				'singular_name' => __( 'FAQ', 'jollity' ),
				'add_new_item'  => __( 'Add new question', 'jollity' ),
				'edit_item'     => __( 'Edit question', 'jollity' ),
				'all_items'     => __( 'All FAQs', 'jollity' ),
			),
			'public'              => false,
			'show_ui'             => true,
			'show_in_rest'        => true,
			'menu_icon'           => 'dashicons-editor-help',
			'menu_position'       => 22,
			'supports'            => array( 'title', 'editor', 'page-attributes' ),
			'exclude_from_search' => true,
		)
	);

	register_taxonomy(
		'faq_group',
		'jec_faq',
		array(
			'labels'            => array(
				'name'          => __( 'FAQ groups', 'jollity' ),
				'singular_name' => __( 'FAQ group', 'jollity' ),
				'add_new_item'  => __( 'Add new FAQ group', 'jollity' ),
			),
			'hierarchical'      => true,
			'public'            => false,
			'show_ui'           => true,
			'show_in_rest'      => true,
			'show_admin_column' => true,
		)
	);

	register_post_type(
		'jec_faculty',
		array(
			'labels'        => array(
				'name'          => __( 'Faculty', 'jollity' ),
				'singular_name' => __( 'Faculty member', 'jollity' ),
				'add_new_item'  => __( 'Add faculty member', 'jollity' ),
				'edit_item'     => __( 'Edit faculty member', 'jollity' ),
			),
			'public'        => false,
			'show_ui'       => true,
			'show_in_rest'  => true,
			'menu_icon'     => 'dashicons-groups',
			'menu_position' => 23,
			'supports'      => array( 'title', 'editor', 'thumbnail', 'page-attributes' ),
		)
	);
}

add_filter( 'enter_title_here', 'jec_title_placeholder', 10, 2 );
/**
 * Clear title placeholders.
 *
 * @param string  $text Placeholder.
 * @param WP_Post $post Post.
 */
function jec_title_placeholder( $text, $post ) {
	switch ( $post->post_type ) {
		case 'jec_faq':
			return __( 'Type the question', 'jollity' );
		case 'jec_testimonial':
			return __( 'Student name', 'jollity' );
		case 'jec_faculty':
			return __( 'Faculty member name', 'jollity' );
		case 'jec_course':
			return __( 'Course name', 'jollity' );
	}
	return $text;
}

/**
 * Get FAQs for a group (term ID or slug).
 *
 * @param int|string $group Term.
 * @param int        $limit Limit.
 * @return WP_Post[]
 */
function jec_get_faqs( $group, $limit = -1 ) {
	if ( empty( $group ) ) {
		return array();
	}
	$field = is_numeric( $group ) ? 'term_id' : 'slug';
	return get_posts(
		array(
			'post_type'      => 'jec_faq',
			'posts_per_page' => $limit ? (int) $limit : -1,
			'orderby'        => array( 'menu_order' => 'ASC', 'date' => 'ASC' ),
			'tax_query'      => array(
				array(
					'taxonomy' => 'faq_group',
					'field'    => $field,
					'terms'    => $group,
				),
			),
		)
	);
}
