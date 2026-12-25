<?php
/**
 * Dynamic (server-rendered) blocks. Every homepage/landing section is a block whose
 * content is edited in the block editor sidebar — nothing is hard-coded in templates.
 *
 * @package Jollity
 */

defined( 'ABSPATH' ) || exit;

/**
 * Shared heading fields.
 */
function jec_heading_fields() {
	return array(
		'eyebrow'  => array( 'control' => 'text', 'label' => __( 'Small label above title', 'jollity' ) ),
		'title'    => array( 'control' => 'text', 'label' => __( 'Section title', 'jollity' ), 'help' => __( 'Wrap words in *asterisks* to highlight them.', 'jollity' ) ),
		'subtitle' => array( 'control' => 'textarea', 'label' => __( 'Section intro text', 'jollity' ) ),
		'align'    => array(
			'control' => 'select',
			'label'   => __( 'Heading alignment', 'jollity' ),
			'options' => array( 'center' => __( 'Centre', 'jollity' ), 'left' => __( 'Left', 'jollity' ) ),
			'default' => 'center',
		),
	);
}

/**
 * Shared layout fields.
 */
function jec_layout_fields() {
	return array(
		'background' => array(
			'control' => 'select',
			'label'   => __( 'Background', 'jollity' ),
			'options' => array(
				'none'     => __( 'White', 'jollity' ),
				'soft'     => __( 'Soft tint', 'jollity' ),
				'dark'     => __( 'Deep (dark)', 'jollity' ),
				'gradient' => __( 'Brand gradient', 'jollity' ),
			),
			'default' => 'none',
		),
		'anchor_id'  => array( 'control' => 'text', 'label' => __( 'Section ID (for #links)', 'jollity' ) ),
	);
}

/**
 * Block definitions.
 */
function jec_block_definitions() {
	$h      = jec_heading_fields();
	$layout = jec_layout_fields();
	$button = array(
		'btn_label' => array( 'control' => 'text', 'label' => __( 'Button label', 'jollity' ) ),
		'btn_url'   => array( 'control' => 'url', 'label' => __( 'Button link', 'jollity' ) ),
	);

	return array(
		'hero'         => array(
			'title'       => __( 'Hero with 3D scene', 'jollity' ),
			'icon'        => 'superhero',
			'description' => __( 'Main page hero with headline, buttons, trust chips and an interactive three.js scene.', 'jollity' ),
			'fields'      => array(
				'eyebrow'        => array( 'control' => 'text', 'label' => __( 'Badge text', 'jollity' ) ),
				'title'          => array( 'control' => 'textarea', 'label' => __( 'Headline (H1)', 'jollity' ), 'help' => __( 'Wrap words in *asterisks* for the gradient highlight.', 'jollity' ) ),
				'subtitle'       => array( 'control' => 'textarea', 'label' => __( 'Intro paragraph', 'jollity' ) ),
				'btn1_label'     => array( 'control' => 'text', 'label' => __( 'Primary button label', 'jollity' ) ),
				'btn1_url'       => array( 'control' => 'url', 'label' => __( 'Primary button link', 'jollity' ) ),
				'btn2_label'     => array( 'control' => 'text', 'label' => __( 'Secondary button label', 'jollity' ) ),
				'btn2_url'       => array( 'control' => 'url', 'label' => __( 'Secondary button link', 'jollity' ) ),
				'show_search'    => array( 'control' => 'toggle', 'label' => __( 'Show course search', 'jollity' ), 'default' => false ),
				'search_placeholder' => array( 'control' => 'text', 'label' => __( 'Search placeholder', 'jollity' ) ),
				'trust_text'     => array( 'control' => 'text', 'label' => __( 'Trust line (supports {rating}, {reviews})', 'jollity' ) ),
				'chips'          => array(
					'control' => 'repeater',
					'label'   => __( 'Floating chips over the 3D scene', 'jollity' ),
					'fields'  => array(
						'icon'  => array( 'control' => 'select', 'label' => __( 'Icon', 'jollity' ), 'options' => 'icons' ),
						'label' => array( 'control' => 'text', 'label' => __( 'Text', 'jollity' ) ),
						'sub'   => array( 'control' => 'text', 'label' => __( 'Small text', 'jollity' ) ),
					),
				),
				'scene'          => array(
					'control' => 'select',
					'label'   => __( '3D scene style', 'jollity' ),
					'options' => array( 'hero' => __( 'Knowledge core (orbiting skills)', 'jollity' ), 'orb' => __( 'Minimal orb', 'jollity' ) ),
					'default' => 'hero',
				),
				'image'          => array( 'control' => 'media', 'label' => __( 'Optional image (replaces the 3D scene)', 'jollity' ) ),
			),
		),
		'stats'        => array(
			'title'  => __( 'Counters / stats', 'jollity' ),
			'icon'   => 'chart-bar',
			'fields' => array_merge(
				array(
					'items' => array(
						'control' => 'repeater',
						'label'   => __( 'Counters', 'jollity' ),
						'fields'  => array(
							'value'  => array( 'control' => 'text', 'label' => __( 'Number (supports {years}, {courses}, {rating}, {reviews})', 'jollity' ) ),
							'suffix' => array( 'control' => 'text', 'label' => __( 'Suffix (e.g. +)', 'jollity' ) ),
							'label'  => array( 'control' => 'text', 'label' => __( 'Label', 'jollity' ) ),
							'icon'   => array( 'control' => 'select', 'label' => __( 'Icon', 'jollity' ), 'options' => 'icons' ),
						),
					),
					'scene' => array( 'control' => 'toggle', 'label' => __( 'Animated 3D particle wave behind', 'jollity' ), 'default' => true ),
				),
				$layout
			),
		),
		'marquee'      => array(
			'title'  => __( 'Scrolling ticker', 'jollity' ),
			'icon'   => 'editor-insertmore',
			'fields' => array(
				'source' => array(
					'control' => 'select',
					'label'   => __( 'Items source', 'jollity' ),
					'options' => array( 'manual' => __( 'Typed list', 'jollity' ), 'courses' => __( 'Course titles', 'jollity' ) ),
					'default' => 'manual',
				),
				'items'  => array( 'control' => 'textarea', 'label' => __( 'Items (one per line)', 'jollity' ) ),
				'style'  => array(
					'control' => 'select',
					'label'   => __( 'Style', 'jollity' ),
					'options' => array( 'brand' => __( 'Brand band', 'jollity' ), 'light' => __( 'Light', 'jollity' ) ),
					'default' => 'brand',
				),
			),
		),
		'categories'   => array(
			'title'  => __( 'Course categories', 'jollity' ),
			'icon'   => 'category',
			'fields' => array_merge( $h, array( 'count_label' => array( 'control' => 'text', 'label' => __( 'Count label (e.g. courses)', 'jollity' ) ), 'count_label_one' => array( 'control' => 'text', 'label' => __( 'Count label for 1 (e.g. course)', 'jollity' ) ) ), $layout ),
		),
		'courses'      => array(
			'title'  => __( 'Courses grid', 'jollity' ),
			'icon'   => 'welcome-learn-more',
			'fields' => array_merge(
				$h,
				array(
					'category'      => array( 'control' => 'select', 'label' => __( 'Limit to category', 'jollity' ), 'options' => 'terms:course_category' ),
					'number'        => array( 'control' => 'number', 'label' => __( 'Number of courses (0 = all)', 'jollity' ), 'default' => 6, 'type' => 'number' ),
					'featured_only' => array( 'control' => 'toggle', 'label' => __( 'Featured courses only', 'jollity' ), 'default' => false ),
					'show_filter'   => array( 'control' => 'toggle', 'label' => __( 'Show category filter tabs', 'jollity' ), 'default' => true ),
					'all_label'     => array( 'control' => 'text', 'label' => __( 'Filter "All" label', 'jollity' ) ),
				),
				$button,
				$layout
			),
		),
		'about'        => array(
			'title'  => __( 'About / intro with image', 'jollity' ),
			'icon'   => 'id-alt',
			'fields' => array_merge(
				array(
					'eyebrow'     => $h['eyebrow'],
					'title'       => $h['title'],
					'content'     => array( 'control' => 'textarea', 'label' => __( 'Text (blank line = new paragraph)', 'jollity' ) ),
					'points'      => array( 'control' => 'textarea', 'label' => __( 'Tick-list points (one per line)', 'jollity' ) ),
					'image'       => array( 'control' => 'media', 'label' => __( 'Main image', 'jollity' ) ),
					'image2'      => array( 'control' => 'media', 'label' => __( 'Second (small) image', 'jollity' ) ),
					'badge_value' => array( 'control' => 'text', 'label' => __( 'Badge number (e.g. {years}+)', 'jollity' ) ),
					'badge_label' => array( 'control' => 'text', 'label' => __( 'Badge label', 'jollity' ) ),
					'reverse'     => array( 'control' => 'toggle', 'label' => __( 'Image on the right', 'jollity' ), 'default' => false ),
				),
				$button,
				$layout
			),
		),
		'features'     => array(
			'title'  => __( 'Feature cards', 'jollity' ),
			'icon'   => 'star-filled',
			'fields' => array_merge(
				$h,
				array(
					'columns' => array(
						'control' => 'select',
						'label'   => __( 'Columns', 'jollity' ),
						'options' => array( '2' => '2', '3' => '3', '4' => '4' ),
						'default' => '3',
					),
					'style'   => array(
						'control' => 'select',
						'label'   => __( 'Card style', 'jollity' ),
						'options' => array( 'cards' => __( 'Cards', 'jollity' ), 'glass' => __( 'Glass (use on dark background)', 'jollity' ), 'minimal' => __( 'Minimal', 'jollity' ) ),
						'default' => 'cards',
					),
					'items'   => array(
						'control' => 'repeater',
						'label'   => __( 'Cards', 'jollity' ),
						'fields'  => array(
							'icon'  => array( 'control' => 'select', 'label' => __( 'Icon', 'jollity' ), 'options' => 'icons' ),
							'title' => array( 'control' => 'text', 'label' => __( 'Title', 'jollity' ) ),
							'text'  => array( 'control' => 'textarea', 'label' => __( 'Text', 'jollity' ) ),
							'url'   => array( 'control' => 'url', 'label' => __( 'Link (optional)', 'jollity' ) ),
						),
					),
				),
				$layout
			),
		),
		'process'      => array(
			'title'  => __( 'Steps / process', 'jollity' ),
			'icon'   => 'editor-ol',
			'fields' => array_merge(
				$h,
				array(
					'items' => array(
						'control' => 'repeater',
						'label'   => __( 'Steps', 'jollity' ),
						'fields'  => array(
							'icon'  => array( 'control' => 'select', 'label' => __( 'Icon', 'jollity' ), 'options' => 'icons' ),
							'title' => array( 'control' => 'text', 'label' => __( 'Title', 'jollity' ) ),
							'text'  => array( 'control' => 'textarea', 'label' => __( 'Text', 'jollity' ) ),
						),
					),
				),
				$layout
			),
		),
		'testimonials' => array(
			'title'  => __( 'Testimonials', 'jollity' ),
			'icon'   => 'format-quote',
			'fields' => array_merge(
				$h,
				array(
					'number'      => array( 'control' => 'number', 'label' => __( 'Number to show (0 = all)', 'jollity' ), 'default' => 6, 'type' => 'number' ),
					'show_badge'  => array( 'control' => 'toggle', 'label' => __( 'Show Google rating badge', 'jollity' ), 'default' => true ),
					'badge_text'  => array( 'control' => 'text', 'label' => __( 'Badge text (supports {rating}, {reviews})', 'jollity' ) ),
					'badge_link'  => array( 'control' => 'text', 'label' => __( 'Badge link label', 'jollity' ) ),
				),
				$layout
			),
		),
		'faculty'      => array(
			'title'  => __( 'Faculty / team', 'jollity' ),
			'icon'   => 'groups',
			'fields' => array_merge( $h, array( 'number' => array( 'control' => 'number', 'label' => __( 'Number (0 = all)', 'jollity' ), 'default' => 0, 'type' => 'number' ) ), $layout ),
		),
		'faq'          => array(
			'title'  => __( 'FAQs (with FAQ schema)', 'jollity' ),
			'icon'   => 'editor-help',
			'fields' => array_merge(
				$h,
				array(
					'group'  => array( 'control' => 'select', 'label' => __( 'FAQ group', 'jollity' ), 'options' => 'terms:faq_group' ),
					'limit'  => array( 'control' => 'number', 'label' => __( 'Max questions (0 = all)', 'jollity' ), 'default' => 0, 'type' => 'number' ),
					'layout' => array(
						'control' => 'select',
						'label'   => __( 'Layout', 'jollity' ),
						'options' => array( 'split' => __( 'Heading left, questions right', 'jollity' ), 'stack' => __( 'Stacked', 'jollity' ) ),
						'default' => 'split',
					),
				),
				$button,
				$layout
			),
		),
		'cta'          => array(
			'title'  => __( 'Call to action band', 'jollity' ),
			'icon'   => 'megaphone',
			'fields' => array(
				'eyebrow'    => $h['eyebrow'],
				'title'      => $h['title'],
				'text'       => array( 'control' => 'textarea', 'label' => __( 'Text', 'jollity' ) ),
				'btn1_label' => array( 'control' => 'text', 'label' => __( 'Primary button label', 'jollity' ) ),
				'btn1_url'   => array( 'control' => 'url', 'label' => __( 'Primary button link', 'jollity' ) ),
				'btn2_label' => array( 'control' => 'text', 'label' => __( 'Secondary button label', 'jollity' ) ),
				'btn2_url'   => array( 'control' => 'url', 'label' => __( 'Secondary button link', 'jollity' ) ),
				'scene'      => array( 'control' => 'toggle', 'label' => __( '3D orb decoration', 'jollity' ), 'default' => true ),
				'anchor_id'  => $layout['anchor_id'],
			),
		),
		'inquiry'      => array(
			'title'  => __( 'Enquiry form', 'jollity' ),
			'icon'   => 'email-alt',
			'fields' => array_merge(
				$h,
				array(
					'form_title'   => array( 'control' => 'text', 'label' => __( 'Form card title', 'jollity' ) ),
					'button_label' => array( 'control' => 'text', 'label' => __( 'Submit button label', 'jollity' ) ),
					'success'      => array( 'control' => 'textarea', 'label' => __( 'Success message', 'jollity' ) ),
					'consent'      => array( 'control' => 'text', 'label' => __( 'Consent note under the button', 'jollity' ) ),
					'points'       => array( 'control' => 'textarea', 'label' => __( 'Left column tick points (one per line)', 'jollity' ) ),
					'show_contact' => array( 'control' => 'toggle', 'label' => __( 'Show phone / WhatsApp / address beside the form', 'jollity' ), 'default' => true ),
				),
				$layout
			),
		),
		'contact'      => array(
			'title'  => __( 'Contact cards + map', 'jollity' ),
			'icon'   => 'location-alt',
			'fields' => array_merge(
				$h,
				array(
					'label_phone'   => array( 'control' => 'text', 'label' => __( 'Card title: phone', 'jollity' ) ),
					'label_email'   => array( 'control' => 'text', 'label' => __( 'Card title: email', 'jollity' ) ),
					'label_address' => array( 'control' => 'text', 'label' => __( 'Card title: address', 'jollity' ) ),
					'label_hours'   => array( 'control' => 'text', 'label' => __( 'Card title: hours', 'jollity' ) ),
					'directions'    => array( 'control' => 'text', 'label' => __( 'Directions link label', 'jollity' ) ),
					'show_map'      => array( 'control' => 'toggle', 'label' => __( 'Show Google map', 'jollity' ), 'default' => true ),
				),
				$layout
			),
		),
		'posts'        => array(
			'title'  => __( 'Latest blog posts', 'jollity' ),
			'icon'   => 'admin-post',
			'fields' => array_merge(
				$h,
				array(
					'number'   => array( 'control' => 'number', 'label' => __( 'Number of posts', 'jollity' ), 'default' => 3, 'type' => 'number' ),
					'category' => array( 'control' => 'select', 'label' => __( 'Category', 'jollity' ), 'options' => 'terms:category' ),
				),
				$button,
				$layout
			),
		),
		'facts'        => array(
			'title'       => __( 'Quick facts (AI & search friendly)', 'jollity' ),
			'icon'        => 'list-view',
			'description' => __( 'A clear fact sheet that search engines and AI assistants can quote.', 'jollity' ),
			'fields'      => array_merge(
				$h,
				array(
					'auto'  => array( 'control' => 'toggle', 'label' => __( 'Include business facts from the Customizer', 'jollity' ), 'default' => true ),
					'items' => array(
						'control' => 'repeater',
						'label'   => __( 'Extra facts', 'jollity' ),
						'fields'  => array(
							'label' => array( 'control' => 'text', 'label' => __( 'Label', 'jollity' ) ),
							'value' => array( 'control' => 'text', 'label' => __( 'Value', 'jollity' ) ),
						),
					),
				),
				$layout
			),
		),
		'gallery'      => array(
			'title'  => __( 'Photo gallery', 'jollity' ),
			'icon'   => 'format-gallery',
			'fields' => array_merge(
				$h,
				array(
					'items' => array(
						'control' => 'repeater',
						'label'   => __( 'Photos', 'jollity' ),
						'fields'  => array(
							'image'   => array( 'control' => 'media', 'label' => __( 'Image', 'jollity' ) ),
							'caption' => array( 'control' => 'text', 'label' => __( 'Caption', 'jollity' ) ),
						),
					),
					'empty_text' => array( 'control' => 'text', 'label' => __( 'Message when no photos are added (visible to editors only)', 'jollity' ) ),
				),
				$layout
			),
		),
		'rich'         => array(
			'title'  => __( 'Text section with heading', 'jollity' ),
			'icon'   => 'text',
			'fields' => array_merge(
				$h,
				array(
					'content' => array( 'control' => 'textarea', 'label' => __( 'Text (blank line = new paragraph)', 'jollity' ) ),
					'points'  => array( 'control' => 'textarea', 'label' => __( 'Tick-list points (one per line)', 'jollity' ) ),
				),
				$button,
				$layout
			),
		),
	);
}

/**
 * Convert field definitions to block attribute schema.
 *
 * @param array $fields Fields.
 */
function jec_fields_to_attributes( $fields ) {
	$attrs = array();
	foreach ( $fields as $key => $f ) {
		switch ( $f['control'] ) {
			case 'toggle':
				$type = 'boolean';
				break;
			case 'number':
				$type = 'number';
				break;
			case 'repeater':
				$type = 'array';
				break;
			case 'media':
				$type = 'object';
				break;
			default:
				$type = 'string';
		}
		$attr = array( 'type' => $type );
		if ( array_key_exists( 'default', $f ) ) {
			$attr['default'] = $f['default'];
		} elseif ( 'array' === $type ) {
			$attr['default'] = array();
		}
		$attrs[ $key ] = $attr;
	}
	return $attrs;
}

add_action( 'init', 'jec_register_blocks' );
/**
 * Register blocks and the shared editor script.
 */
function jec_register_blocks() {
	wp_register_script(
		'jec-blocks-editor',
		JEC_URI . '/assets/js/blocks-editor.js',
		array( 'wp-blocks', 'wp-element', 'wp-block-editor', 'wp-components', 'wp-server-side-render', 'wp-i18n', 'wp-data' ),
		JEC_VERSION,
		true
	);

	foreach ( jec_block_definitions() as $slug => $def ) {
		register_block_type(
			'jec/' . $slug,
			array(
				'api_version'     => 3,
				'title'           => $def['title'],
				'category'        => 'jollity',
				'attributes'      => jec_fields_to_attributes( $def['fields'] ),
				'editor_script'   => 'jec-blocks-editor',
				'render_callback' => function ( $attributes ) use ( $slug ) {
					$fn = 'jec_render_' . $slug;
					return function_exists( $fn ) ? call_user_func( $fn, $attributes ) : '';
				},
				'supports'        => array(
					'html'     => false,
					'align'    => false,
					'multiple' => true,
				),
			)
		);
	}
}

add_filter( 'block_categories_all', 'jec_block_category' );
/**
 * Block category.
 *
 * @param array $cats Categories.
 */
function jec_block_category( $cats ) {
	array_unshift(
		$cats,
		array(
			'slug'  => 'jollity',
			'title' => __( 'Jollity sections', 'jollity' ),
			'icon'  => null,
		)
	);
	return $cats;
}

add_action( 'enqueue_block_editor_assets', 'jec_block_editor_data' );
/**
 * Pass block definitions and dynamic choices to the editor.
 */
function jec_block_editor_data() {
	$defs = array();
	foreach ( jec_block_definitions() as $slug => $def ) {
		$defs[] = array(
			'name'        => 'jec/' . $slug,
			'title'       => $def['title'],
			'icon'        => $def['icon'],
			'description' => $def['description'] ?? '',
			'fields'      => $def['fields'],
		);
	}

	$terms = array();
	foreach ( array( 'course_category', 'faq_group', 'category' ) as $tax ) {
		$list = array( array( 'value' => '', 'label' => __( '— All / none —', 'jollity' ) ) );
		$got  = get_terms(
			array(
				'taxonomy'   => $tax,
				'hide_empty' => false,
			)
		);
		if ( ! is_wp_error( $got ) ) {
			foreach ( $got as $t ) {
				$list[] = array( 'value' => (string) $t->term_id, 'label' => $t->name );
			}
		}
		$terms[ $tax ] = $list;
	}

	wp_localize_script(
		'jec-blocks-editor',
		'JEC_BLOCKS',
		array(
			'blocks' => $defs,
			'icons'  => array_keys( jec_icon_library() ),
			'terms'  => $terms,
			'i18n'   => array(
				'content'  => __( 'Content', 'jollity' ),
				'add'      => __( 'Add item', 'jollity' ),
				'remove'   => __( 'Remove', 'jollity' ),
				'up'       => __( 'Move up', 'jollity' ),
				'down'     => __( 'Move down', 'jollity' ),
				'item'     => __( 'Item', 'jollity' ),
				'choose'   => __( 'Choose image', 'jollity' ),
				'replace'  => __( 'Replace image', 'jollity' ),
				'empty'    => __( 'This section is empty — add content in the block settings sidebar.', 'jollity' ),
			),
		)
	);
}
