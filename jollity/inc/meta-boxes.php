<?php
/**
 * Definition-driven meta boxes (course details, SEO, testimonials, faculty) and term meta.
 *
 * @package Jollity
 */

defined( 'ABSPATH' ) || exit;

add_action( 'init', fn() => add_post_type_support( 'page', 'excerpt' ) );

/**
 * FAQ group choices.
 */
function jec_faq_group_choices() {
	$choices = array( '' => __( '— None —', 'jollity' ) );
	$terms   = get_terms(
		array(
			'taxonomy'   => 'faq_group',
			'hide_empty' => false,
		)
	);
	if ( ! is_wp_error( $terms ) ) {
		foreach ( $terms as $t ) {
			$choices[ $t->term_id ] = $t->name;
		}
	}
	return $choices;
}

/**
 * Meta box definitions.
 */
function jec_meta_boxes() {
	$icons = array( '' => __( '— Default —', 'jollity' ) ) + jec_icon_choices();
	return array(
		'jec_course_details' => array(
			'title'   => __( 'Course details', 'jollity' ),
			'screens' => array( 'jec_course' ),
			'context' => 'normal',
			'fields'  => array(
				'duration'    => array( __( 'Duration', 'jollity' ), 'text', __( 'e.g. 3 Months', 'jollity' ) ),
				'level'       => array( __( 'Level', 'jollity' ), 'text', __( 'e.g. Beginner, Certificate, Diploma', 'jollity' ) ),
				'mode'        => array( __( 'Mode / batch type', 'jollity' ), 'text', __( 'e.g. Classroom + practical lab', 'jollity' ) ),
				'schedule'    => array( __( 'Batch timings', 'jollity' ), 'text' ),
				'eligibility' => array( __( 'Eligibility', 'jollity' ), 'text' ),
				'certificate' => array( __( 'Certificate awarded', 'jollity' ), 'text' ),
				'code'        => array( __( 'Course code', 'jollity' ), 'text' ),
				'fee'         => array( __( 'Fee (optional, numbers only for schema)', 'jollity' ), 'text' ),
				'language'    => array( __( 'Teaching language(s)', 'jollity' ), 'text', __( 'e.g. Gujarati, Hindi, English', 'jollity' ) ),
				'icon'        => array( __( 'Icon', 'jollity' ), 'select', '', $icons ),
				'badge'       => array( __( 'Badge text', 'jollity' ), 'text', __( 'e.g. New, Popular, Govt. job ready', 'jollity' ) ),
				'featured'    => array( __( 'Featured course', 'jollity' ), 'checkbox' ),
				'syllabus'    => array( __( 'Syllabus modules (one per line)', 'jollity' ), 'textarea' ),
				'highlights'  => array( __( 'Key highlights (one per line)', 'jollity' ), 'textarea' ),
				'careers'     => array( __( 'Career options (one per line)', 'jollity' ), 'textarea' ),
				'faq_group'   => array( __( 'FAQ group shown on this course', 'jollity' ), 'select', '', 'jec_faq_group_choices' ),
			),
		),
		'jec_testimonial_details' => array(
			'title'   => __( 'Testimonial details', 'jollity' ),
			'screens' => array( 'jec_testimonial' ),
			'context' => 'normal',
			'fields'  => array(
				't_role'       => array( __( 'Course / role', 'jollity' ), 'text' ),
				't_rating'     => array( __( 'Rating (1–5)', 'jollity' ), 'number' ),
				't_source'     => array( __( 'Source label', 'jollity' ), 'text', __( 'e.g. Google review', 'jollity' ) ),
				't_source_url' => array( __( 'Source link', 'jollity' ), 'url' ),
			),
		),
		'jec_faculty_details'     => array(
			'title'   => __( 'Faculty details', 'jollity' ),
			'screens' => array( 'jec_faculty' ),
			'context' => 'normal',
			'fields'  => array(
				'f_role'       => array( __( 'Designation', 'jollity' ), 'text' ),
				'f_experience' => array( __( 'Experience', 'jollity' ), 'text' ),
				'f_subjects'   => array( __( 'Subjects', 'jollity' ), 'text' ),
			),
		),
		'jec_seo'                 => array(
			'title'   => __( 'SEO & social sharing', 'jollity' ),
			'screens' => array( 'page', 'post', 'jec_course' ),
			'context' => 'normal',
			'fields'  => array(
				'seo_title'   => array( __( 'SEO title', 'jollity' ), 'text', __( 'Ideal: 50–60 characters. Leave empty to use the page title.', 'jollity' ) ),
				'seo_desc'    => array( __( 'Meta description', 'jollity' ), 'textarea', __( 'Ideal: 140–160 characters. Leave empty to use the excerpt.', 'jollity' ) ),
				'og_image'    => array( __( 'Social sharing image', 'jollity' ), 'media', __( '1200×630 px. Falls back to the featured image, then the default image.', 'jollity' ) ),
				'schema_type' => array(
					__( 'Page type (schema)', 'jollity' ),
					'select',
					'',
					array(
						''               => __( 'Automatic', 'jollity' ),
						'WebPage'        => 'WebPage',
						'AboutPage'      => 'AboutPage',
						'ContactPage'    => 'ContactPage',
						'CollectionPage' => 'CollectionPage',
						'ItemPage'       => 'ItemPage',
					),
				),
				'hide_banner' => array( __( 'Hide the page title banner', 'jollity' ), 'checkbox', __( 'Use when the page starts with its own hero block.', 'jollity' ) ),
				'noindex'     => array( __( 'Hide from search engines (noindex)', 'jollity' ), 'checkbox' ),
			),
		),
	);
}

add_action( 'init', 'jec_register_meta', 20 );
/**
 * Register meta so it is available over REST and protected.
 */
function jec_register_meta() {
	foreach ( jec_meta_boxes() as $box ) {
		foreach ( $box['screens'] as $screen ) {
			foreach ( $box['fields'] as $key => $field ) {
				$type = in_array( $field[1], array( 'checkbox', 'number', 'media' ), true ) ? 'integer' : 'string';
				register_post_meta(
					$screen,
					'_jec_' . $key,
					array(
						'type'          => $type,
						'single'        => true,
						'show_in_rest'  => true,
						'auth_callback' => fn() => current_user_can( 'edit_posts' ),
					)
				);
			}
		}
	}
}

add_action( 'add_meta_boxes', 'jec_add_meta_boxes' );
/**
 * Add the meta boxes.
 */
function jec_add_meta_boxes() {
	foreach ( jec_meta_boxes() as $id => $box ) {
		add_meta_box( $id, $box['title'], 'jec_render_meta_box', $box['screens'], $box['context'], 'high' === ( $box['priority'] ?? '' ) ? 'high' : 'default', array( 'id' => $id ) );
	}
}

/**
 * Render a meta box.
 *
 * @param WP_Post $post Post.
 * @param array   $args Args.
 */
function jec_render_meta_box( $post, $args ) {
	$boxes = jec_meta_boxes();
	$box   = $boxes[ $args['args']['id'] ];
	wp_nonce_field( 'jec_meta_' . $args['args']['id'], 'jec_meta_nonce_' . $args['args']['id'] );
	echo '<div class="jec-meta-grid">';
	foreach ( $box['fields'] as $key => $field ) {
		if ( 'hide_banner' === $key && 'page' !== $post->post_type && 'jec_course' !== $post->post_type ) {
			continue;
		}
		$name  = '_jec_' . $key;
		$value = get_post_meta( $post->ID, $name, true );
		jec_render_field( $name, $value, $field );
	}
	echo '</div>';
}

/**
 * Render a single admin field.
 *
 * @param string $name  Input name.
 * @param mixed  $value Value.
 * @param array  $field Definition.
 */
function jec_render_field( $name, $value, $field ) {
	list( $label, $type ) = $field;
	$desc    = $field[2] ?? '';
	$choices = $field[3] ?? array();
	if ( is_string( $choices ) && is_callable( $choices ) ) {
		$choices = call_user_func( $choices );
	}
	$wide = in_array( $type, array( 'textarea', 'media' ), true ) ? ' jec-field--wide' : '';
	echo '<div class="jec-field' . esc_attr( $wide ) . '">';
	if ( 'checkbox' === $type ) {
		printf(
			'<label><input type="checkbox" name="%1$s" value="1" %2$s> %3$s</label>',
			esc_attr( $name ),
			checked( (int) $value, 1, false ),
			esc_html( $label )
		);
	} else {
		printf( '<label for="%1$s"><strong>%2$s</strong></label>', esc_attr( $name ), esc_html( $label ) );
		switch ( $type ) {
			case 'textarea':
				printf( '<textarea id="%1$s" name="%1$s" rows="5" class="widefat">%2$s</textarea>', esc_attr( $name ), esc_textarea( $value ) );
				break;
			case 'select':
				printf( '<select id="%1$s" name="%1$s" class="widefat">', esc_attr( $name ) );
				foreach ( $choices as $k => $v ) {
					printf( '<option value="%s" %s>%s</option>', esc_attr( $k ), selected( (string) $value, (string) $k, false ), esc_html( $v ) );
				}
				echo '</select>';
				break;
			case 'media':
				$url = $value ? wp_get_attachment_image_url( (int) $value, 'medium' ) : '';
				printf(
					'<div class="jec-media-field"><input type="hidden" name="%1$s" value="%2$s"><img src="%3$s" alt="" style="%4$s"><button type="button" class="button jec-media-pick">%5$s</button> <button type="button" class="button-link jec-media-clear">%6$s</button></div>',
					esc_attr( $name ),
					esc_attr( $value ),
					esc_url( $url ),
					$url ? 'max-width:240px;display:block;margin:6px 0' : 'display:none',
					esc_html__( 'Choose image', 'jollity' ),
					esc_html__( 'Remove', 'jollity' )
				);
				break;
			default:
				printf(
					'<input type="%1$s" id="%2$s" name="%2$s" value="%3$s" class="widefat">',
					esc_attr( in_array( $type, array( 'number', 'url' ), true ) ? $type : 'text' ),
					esc_attr( $name ),
					esc_attr( $value )
				);
		}
	}
	if ( $desc ) {
		printf( '<p class="description">%s</p>', esc_html( $desc ) );
	}
	echo '</div>';
}

add_action( 'save_post', 'jec_save_meta_boxes', 10, 2 );
/**
 * Save meta boxes.
 *
 * @param int     $post_id Post ID.
 * @param WP_Post $post    Post.
 */
function jec_save_meta_boxes( $post_id, $post ) {
	if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || wp_is_post_revision( $post_id ) || ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	foreach ( jec_meta_boxes() as $id => $box ) {
		if ( ! in_array( $post->post_type, $box['screens'], true ) ) {
			continue;
		}
		$nonce = 'jec_meta_nonce_' . $id;
		if ( ! isset( $_POST[ $nonce ] ) || ! wp_verify_nonce( sanitize_key( wp_unslash( $_POST[ $nonce ] ) ), 'jec_meta_' . $id ) ) {
			continue;
		}
		foreach ( $box['fields'] as $key => $field ) {
			$name = '_jec_' . $key;
			$raw  = isset( $_POST[ $name ] ) ? wp_unslash( $_POST[ $name ] ) : ''; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
			switch ( $field[1] ) {
				case 'textarea':
					$val = sanitize_textarea_field( $raw );
					break;
				case 'checkbox':
				case 'number':
				case 'media':
					$val = absint( $raw );
					break;
				case 'url':
					$val = esc_url_raw( $raw );
					break;
				default:
					$val = sanitize_text_field( $raw );
			}
			if ( '' === $val || 0 === $val ) {
				delete_post_meta( $post_id, $name );
			} else {
				update_post_meta( $post_id, $name, $val );
			}
		}
	}
}

/**
 * Get a post meta value from the theme namespace.
 *
 * @param string   $key  Key without prefix.
 * @param int|null $post Post ID.
 */
function jec_meta( $key, $post = null ) {
	$post = $post ? $post : get_the_ID();
	return get_post_meta( $post, '_jec_' . $key, true );
}

/* -------------------------------------------------------------------------
 * Course category term meta: icon + FAQ group.
 * ---------------------------------------------------------------------- */

add_action( 'course_category_add_form_fields', 'jec_term_fields_add' );
add_action( 'course_category_edit_form_fields', 'jec_term_fields_edit' );
add_action( 'created_course_category', 'jec_save_term_fields' );
add_action( 'edited_course_category', 'jec_save_term_fields' );

/**
 * Term fields on the add screen.
 */
function jec_term_fields_add() {
	wp_nonce_field( 'jec_term', 'jec_term_nonce' );
	echo '<div class="form-field"><label for="jec_icon">' . esc_html__( 'Icon', 'jollity' ) . '</label>';
	jec_term_icon_select( '' );
	echo '</div><div class="form-field"><label for="jec_faq_group">' . esc_html__( 'FAQ group for this category page', 'jollity' ) . '</label>';
	jec_term_faq_select( '' );
	echo '</div>';
}

/**
 * Term fields on the edit screen.
 *
 * @param WP_Term $term Term.
 */
function jec_term_fields_edit( $term ) {
	wp_nonce_field( 'jec_term', 'jec_term_nonce' );
	echo '<tr class="form-field"><th><label for="jec_icon">' . esc_html__( 'Icon', 'jollity' ) . '</label></th><td>';
	jec_term_icon_select( get_term_meta( $term->term_id, 'jec_icon', true ) );
	echo '</td></tr><tr class="form-field"><th><label for="jec_faq_group">' . esc_html__( 'FAQ group for this category page', 'jollity' ) . '</label></th><td>';
	jec_term_faq_select( get_term_meta( $term->term_id, 'jec_faq_group', true ) );
	echo '</td></tr>';
}

/**
 * Icon select.
 *
 * @param string $value Value.
 */
function jec_term_icon_select( $value ) {
	echo '<select name="jec_icon" id="jec_icon"><option value="">—</option>';
	foreach ( jec_icon_choices() as $k => $v ) {
		printf( '<option value="%s" %s>%s</option>', esc_attr( $k ), selected( $value, $k, false ), esc_html( $v ) );
	}
	echo '</select>';
}

/**
 * FAQ group select.
 *
 * @param string $value Value.
 */
function jec_term_faq_select( $value ) {
	echo '<select name="jec_faq_group" id="jec_faq_group">';
	foreach ( jec_faq_group_choices() as $k => $v ) {
		printf( '<option value="%s" %s>%s</option>', esc_attr( $k ), selected( (string) $value, (string) $k, false ), esc_html( $v ) );
	}
	echo '</select>';
}

/**
 * Save term fields.
 *
 * @param int $term_id Term ID.
 */
function jec_save_term_fields( $term_id ) {
	if ( ! isset( $_POST['jec_term_nonce'] ) || ! wp_verify_nonce( sanitize_key( wp_unslash( $_POST['jec_term_nonce'] ) ), 'jec_term' ) ) {
		return;
	}
	if ( isset( $_POST['jec_icon'] ) ) {
		update_term_meta( $term_id, 'jec_icon', sanitize_key( wp_unslash( $_POST['jec_icon'] ) ) );
	}
	if ( isset( $_POST['jec_faq_group'] ) ) {
		update_term_meta( $term_id, 'jec_faq_group', absint( $_POST['jec_faq_group'] ) );
	}
}

/* -------------------------------------------------------------------------
 * Admin assets for the fields.
 * ---------------------------------------------------------------------- */

add_action( 'admin_enqueue_scripts', 'jec_admin_assets' );
/**
 * Admin styles and media picker.
 *
 * @param string $hook Hook.
 */
function jec_admin_assets( $hook ) {
	if ( ! in_array( $hook, array( 'post.php', 'post-new.php' ), true ) ) {
		return;
	}
	wp_enqueue_media();
	wp_add_inline_style( 'wp-admin', '.jec-meta-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(260px,1fr));gap:14px 20px}.jec-field--wide{grid-column:1/-1}.jec-field label{display:block;margin-bottom:4px}.jec-field .description{margin-top:4px}' );
	wp_add_inline_script(
		'media-editor',
		"jQuery(function($){\$(document).on('click','.jec-media-pick',function(e){e.preventDefault();var w=\$(this).closest('.jec-media-field');var f=wp.media({title:'Select image',multiple:false,library:{type:'image'}});f.on('select',function(){var a=f.state().get('selection').first().toJSON();w.find('input').val(a.id);w.find('img').attr('src',(a.sizes&&a.sizes.medium?a.sizes.medium.url:a.url)).css({display:'block',maxWidth:'240px',margin:'6px 0'});});f.open();});\$(document).on('click','.jec-media-clear',function(e){e.preventDefault();var w=\$(this).closest('.jec-media-field');w.find('input').val('');w.find('img').hide();});});"
	);
}
