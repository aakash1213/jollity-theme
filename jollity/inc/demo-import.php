<?php
/**
 * One-click starter content importer (Appearance → Jollity Setup).
 * Creates editable pages, courses, FAQs, testimonials, posts, menus and Customizer values.
 * Nothing it creates is hard-coded in templates: everything lands in the database.
 *
 * @package Jollity
 */

defined( 'ABSPATH' ) || exit;

/**
 * Serialize a theme block.
 *
 * @param string $name  Block slug (without jec/).
 * @param array  $attrs Attributes.
 */
function jec_demo_block( $name, $attrs = array() ) {
	$full = false !== strpos( $name, '/' ) ? $name : 'jec/' . $name;
	return serialize_block(
		array(
			'blockName'    => $full,
			'attrs'        => $attrs,
			'innerBlocks'  => array(),
			'innerHTML'    => '',
			'innerContent' => array(),
		)
	) . "\n\n";
}

/**
 * Core paragraph/heading/list helpers for article content.
 *
 * @param string $html Inner HTML.
 */
function jec_demo_p( $html ) {
	return "<!-- wp:paragraph -->\n<p>{$html}</p>\n<!-- /wp:paragraph -->\n\n";
}

/**
 * Heading block.
 *
 * @param string $text  Text.
 * @param int    $level Level.
 */
function jec_demo_h( $text, $level = 2 ) {
	$attr = 2 === $level ? '' : ' {"level":' . (int) $level . '}';
	return "<!-- wp:heading{$attr} -->\n<h{$level} class=\"wp-block-heading\">{$text}</h{$level}>\n<!-- /wp:heading -->\n\n";
}

/**
 * List block.
 *
 * @param array $items Items (HTML).
 * @param bool  $ordered Ordered.
 */
function jec_demo_list( $items, $ordered = false ) {
	$tag   = $ordered ? 'ol' : 'ul';
	$attr  = $ordered ? ' {"ordered":true}' : '';
	$inner = '';
	foreach ( $items as $i ) {
		$inner .= "<!-- wp:list-item -->\n<li>{$i}</li>\n<!-- /wp:list-item -->\n";
	}
	return "<!-- wp:list{$attr} -->\n<{$tag} class=\"wp-block-list\">{$inner}</{$tag}>\n<!-- /wp:list -->\n\n";
}

/**
 * Sideload a bundled image into the media library (once).
 *
 * @param string $file Filename inside assets/img.
 * @param string $alt  Alt text.
 */
function jec_demo_attachment( $file, $alt ) {
	$existing = get_posts(
		array(
			'post_type'   => 'attachment',
			'meta_key'    => '_jec_demo_file', // phpcs:ignore
			'meta_value'  => $file, // phpcs:ignore
			'numberposts' => 1,
			'orderby'     => 'ID',
			'order'       => 'DESC',
			'fields'      => 'ids',
		)
	);
	$path = JEC_DIR . '/assets/img/' . $file;
	if ( ! file_exists( $path ) ) {
		return $existing ? (int) $existing[0] : 0;
	}
	// Reuse the earlier import only while the bundled file is unchanged, so a new logo in a theme update is picked up.
	$hash = md5_file( $path );
	if ( $existing && get_post_meta( $existing[0], '_jec_demo_hash', true ) === $hash ) {
		return (int) $existing[0];
	}
	require_once ABSPATH . 'wp-admin/includes/image.php';
	$upload = wp_upload_bits( $file, null, file_get_contents( $path ) ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
	if ( ! empty( $upload['error'] ) ) {
		return 0;
	}
	$type = wp_check_filetype( $upload['file'] );
	$id   = wp_insert_attachment(
		array(
			'post_mime_type' => $type['type'],
			'post_title'     => $alt,
			'post_status'    => 'inherit',
		),
		$upload['file']
	);
	if ( is_wp_error( $id ) ) {
		return 0;
	}
	wp_update_attachment_metadata( $id, wp_generate_attachment_metadata( $id, $upload['file'] ) );
	update_post_meta( $id, '_wp_attachment_image_alt', $alt );
	update_post_meta( $id, '_jec_demo_file', $file );
	update_post_meta( $id, '_jec_demo_hash', $hash );
	return (int) $id;
}

/**
 * Create or update a post by slug + type.
 *
 * @param array $data      wp_insert_post data (post_name required).
 * @param array $meta      Meta (without _jec_ prefix).
 * @param bool  $overwrite Overwrite existing.
 * @return int Post ID.
 */
function jec_demo_upsert( $data, $meta = array(), $overwrite = false ) {
	$existing = get_page_by_path( $data['post_name'], OBJECT, $data['post_type'] );
	// An untouched draft (e.g. WordPress's default privacy page) is safe to fill in.
	$untouched = $existing && 'draft' === $existing->post_status && $existing->post_modified === $existing->post_date;
	if ( $existing && ! $overwrite && ! $untouched ) {
		return (int) $existing->ID;
	}
	$data = wp_parse_args(
		$data,
		array(
			'post_status'    => 'publish',
			'comment_status' => 'closed',
			'ping_status'    => 'closed',
		)
	);
	if ( $existing ) {
		$data['ID'] = $existing->ID;
	}
	$id = wp_insert_post( wp_slash( $data ), true );
	if ( is_wp_error( $id ) ) {
		return 0;
	}
	foreach ( $meta as $k => $v ) {
		if ( '' === $v || null === $v ) {
			delete_post_meta( $id, '_jec_' . $k );
		} else {
			update_post_meta( $id, '_jec_' . $k, $v );
		}
	}
	return (int) $id;
}

/**
 * Create a term if missing.
 *
 * @param string $name Name.
 * @param string $tax  Taxonomy.
 * @param array  $args Args.
 */
function jec_demo_term( $name, $tax, $args = array() ) {
	$slug = $args['slug'] ?? sanitize_title( $name );
	$term = get_term_by( 'slug', $slug, $tax );
	if ( $term ) {
		if ( isset( $args['description'] ) ) {
			wp_update_term( $term->term_id, $tax, array( 'description' => $args['description'] ) );
		}
		return (int) $term->term_id;
	}
	$res = wp_insert_term( $name, $tax, $args );
	return is_wp_error( $res ) ? 0 : (int) $res['term_id'];
}

/**
 * Add FAQs to a group.
 *
 * @param string $group     Group name.
 * @param array  $faqs      [ question => answer ].
 * @param bool   $overwrite Overwrite.
 * @return int Group term ID.
 */
function jec_demo_faqs( $group, $faqs, $overwrite = false ) {
	$term_id = jec_demo_term( $group, 'faq_group' );
	$order   = 0;
	foreach ( $faqs as $q => $a ) {
		$order++;
		$id = jec_demo_upsert(
			array(
				'post_type'    => 'jec_faq',
				'post_name'    => sanitize_title( $group . '-' . $q ),
				'post_title'   => $q,
				'post_content' => $a,
				'menu_order'   => $order,
			),
			array(),
			$overwrite
		);
		if ( $id ) {
			wp_set_object_terms( $id, array( $term_id ), 'faq_group', false );
		}
	}
	return $term_id;
}

/**
 * Build or rebuild a nav menu.
 *
 * @param string $name     Menu name.
 * @param string $location Location.
 * @param array  $items    Items: [ title, url|object, children? ].
 */
function jec_demo_menu( $name, $location, $items ) {
	$menu = wp_get_nav_menu_object( $name );
	if ( $menu ) {
		foreach ( (array) wp_get_nav_menu_items( $menu->term_id ) as $old ) {
			wp_delete_post( $old->ID, true );
		}
		$menu_id = $menu->term_id;
	} else {
		$menu_id = wp_create_nav_menu( $name );
	}
	if ( is_wp_error( $menu_id ) ) {
		return;
	}
	$add = function ( $items, $parent = 0 ) use ( &$add, $menu_id ) {
		$pos = 0;
		foreach ( $items as $item ) {
			$pos++;
			$args = array(
				'menu-item-title'     => $item['title'],
				'menu-item-status'    => 'publish',
				'menu-item-parent-id' => $parent,
				'menu-item-position'  => $pos,
			);
			if ( ! empty( $item['page'] ) ) {
				$args['menu-item-object-id'] = $item['page'];
				$args['menu-item-object']    = get_post_type( $item['page'] );
				$args['menu-item-type']      = 'post_type';
			} elseif ( ! empty( $item['term'] ) ) {
				$args['menu-item-object-id'] = $item['term'];
				$args['menu-item-object']    = $item['tax'];
				$args['menu-item-type']      = 'taxonomy';
			} else {
				$args['menu-item-url']  = $item['url'];
				$args['menu-item-type'] = 'custom';
			}
			$id = wp_update_nav_menu_item( $menu_id, 0, $args );
			if ( ! empty( $item['children'] ) && ! is_wp_error( $id ) ) {
				$add( $item['children'], $id );
			}
		}
	};
	$add( $items );
	$locations              = get_theme_mod( 'nav_menu_locations', array() );
	$locations[ $location ] = $menu_id;
	set_theme_mod( 'nav_menu_locations', $locations );
}

/**
 * Replace %%page:slug%% and %%course:slug%% placeholders with permalinks.
 *
 * @param string $content Content.
 * @param array  $pages   Page slug => id.
 * @param array  $courses Course slug => id.
 */
function jec_demo_resolve_links( $content, $pages, $courses ) {
	return preg_replace_callback(
		'/%%(page|course):([a-z0-9-]+)%%/',
		function ( $m ) use ( $pages, $courses ) {
			$map = 'page' === $m[1] ? $pages : $courses;
			return ! empty( $map[ $m[2] ] ) ? get_permalink( $map[ $m[2] ] ) : home_url( '/' );
		},
		$content
	);
}

/**
 * Whether an image setting is empty or still holds an image from the starter content (never one the owner uploaded).
 *
 * @param string $mod Theme mod holding an attachment ID.
 * @return bool
 */
function jec_demo_image_replaceable( $mod ) {
	$id = (int) get_theme_mod( $mod );
	return ! $id || ! get_post( $id ) || get_post_meta( $id, '_jec_demo_file', true );
}

/**
 * Run the import.
 *
 * @param bool $overwrite Overwrite content that already exists.
 * @return array Summary.
 */
function jec_import_demo( $overwrite = false ) {
	jec_register_content_types();
	require JEC_DIR . '/inc/demo/content.php';
	$data = jec_demo_content();

	// Media.
	$logo       = jec_demo_attachment( 'logo.png', 'Jollity Education Center logo' );
	$logo_light = jec_demo_attachment( 'logo-light.png', 'Jollity Education Center logo (light)' );
	$icon       = jec_demo_attachment( 'site-icon.png', 'Jollity Education Center icon' );
	$og         = jec_demo_attachment( 'og-default.jpg', 'Jollity Education Center — computer courses in Veraval with C-DAC certification' );

	// Site settings.
	foreach ( $data['options'] as $k => $v ) {
		update_option( $k, $v );
	}
	$old_icon = (int) get_option( 'site_icon' );
	if ( $icon && ( $overwrite || ! $old_icon || ! get_post( $old_icon ) || get_post_meta( $old_icon, '_jec_demo_file', true ) ) ) {
		update_option( 'site_icon', $icon );
	}

	// Customizer values (only fill empty ones unless overwriting).
	foreach ( $data['mods'] as $k => $v ) {
		if ( $overwrite || '' === get_theme_mod( 'jec_' . $k, '' ) ) {
			set_theme_mod( 'jec_' . $k, $v );
		}
	}
	if ( $logo && ( $overwrite || jec_demo_image_replaceable( 'custom_logo' ) ) ) {
		set_theme_mod( 'custom_logo', $logo );
	}
	if ( $logo_light && ( $overwrite || jec_demo_image_replaceable( 'jec_footer_logo' ) ) ) {
		set_theme_mod( 'jec_footer_logo', $logo_light );
	}
	if ( $og && ( $overwrite || jec_demo_image_replaceable( 'jec_og_image' ) ) ) {
		set_theme_mod( 'jec_og_image', $og );
	}

	// FAQ groups.
	$groups = array();
	foreach ( $data['faq_groups'] as $key => $group ) {
		$groups[ $key ] = jec_demo_faqs( $group['name'], $group['faqs'], $overwrite );
	}

	// Course categories.
	$cats = array();
	foreach ( $data['course_categories'] as $slug => $cat ) {
		$cats[ $slug ] = jec_demo_term(
			$cat['name'],
			'course_category',
			array(
				'slug'        => $slug,
				'description' => $cat['description'],
			)
		);
		update_term_meta( $cats[ $slug ], 'jec_icon', $cat['icon'] );
		if ( ! empty( $cat['faq'] ) && isset( $groups[ $cat['faq'] ] ) ) {
			update_term_meta( $cats[ $slug ], 'jec_faq_group', $groups[ $cat['faq'] ] );
		}
	}

	// Courses.
	$courses = array();
	$order   = 0;
	foreach ( $data['courses'] as $slug => $c ) {
		$order++;
		$faq_id = 0;
		if ( ! empty( $c['faqs'] ) ) {
			$faq_id = jec_demo_faqs( 'Course: ' . $c['title'], $c['faqs'], $overwrite );
		}
		$meta = $c['meta'];
		$meta['faq_group'] = $faq_id ? (string) $faq_id : '';
		$id = jec_demo_upsert(
			array(
				'post_type'    => 'jec_course',
				'post_name'    => $slug,
				'post_title'   => $c['title'],
				'post_excerpt' => $c['excerpt'],
				'post_content' => $c['content'],
				'menu_order'   => $order,
			),
			$meta,
			$overwrite
		);
		if ( $id ) {
			wp_set_object_terms( $id, array( $cats[ $c['cat'] ] ), 'course_category', false );
			$courses[ $slug ] = $id;
		}
	}

	// Testimonials.
	$order = 0;
	foreach ( $data['testimonials'] as $t ) {
		$order++;
		jec_demo_upsert(
			array(
				'post_type'    => 'jec_testimonial',
				'post_name'    => sanitize_title( $t['name'] ),
				'post_title'   => $t['name'],
				'post_content' => $t['text'],
				'menu_order'   => $order,
			),
			array(
				't_role'       => $t['role'],
				't_rating'     => $t['rating'],
				't_source'     => $t['source'],
				't_source_url' => $t['url'],
			),
			$overwrite
		);
	}

	// Pages (content built with group IDs so FAQ blocks point at real groups).
	$pages = array();
	foreach ( $data['pages']( $groups, $courses, $cats ) as $slug => $p ) {
		$pages[ $slug ] = jec_demo_upsert(
			array(
				'post_type'    => 'page',
				'post_name'    => $slug,
				'post_title'   => $p['title'],
				'post_excerpt' => $p['excerpt'] ?? '',
				'post_content' => $p['content'],
				'menu_order'   => $p['order'] ?? 0,
			),
			$p['meta'] ?? array(),
			$overwrite
		);
	}

	// Pretty permalinks (only when the site still uses plain ?p= links).
	if ( ! get_option( 'permalink_structure' ) ) {
		update_option( 'permalink_structure', '/%postname%/' );
		flush_rewrite_rules( false );
	}

	// Blog posts.
	$post_ids  = array();
	$admins    = get_users( array( 'role' => 'administrator', 'number' => 1, 'fields' => 'ID' ) );
	$author_id = get_current_user_id() ? get_current_user_id() : (int) ( $admins[0] ?? 0 );
	foreach ( $data['posts']( $groups, $courses ) as $slug => $p ) {
		$cat_id = jec_demo_term( $p['category'], 'category' );
		$id     = jec_demo_upsert(
			array(
				'post_type'     => 'post',
				'post_author'   => $author_id,
				'post_name'     => $slug,
				'post_title'    => $p['title'],
				'post_excerpt'  => $p['excerpt'],
				'post_content'  => $p['content'],
				'post_category' => array( $cat_id ),
				'post_date'     => $p['date'],
			),
			$p['meta'] ?? array(),
			$overwrite
		);
		$post_ids[] = $id;
		if ( $id && ! empty( $p['tags'] ) ) {
			wp_set_post_tags( $id, $p['tags'] );
		}
	}

	// Resolve %%page:slug%% / %%course:slug%% link placeholders now that every page exists.
	$created = array_merge( array_values( $pages ), $post_ids );
	foreach ( array_filter( $created ) as $pid ) {
		$raw = get_post_field( 'post_content', $pid, 'raw' );
		if ( false === strpos( $raw, '%%' ) ) {
			continue;
		}
		wp_update_post(
			array(
				'ID'           => $pid,
				'post_content' => wp_slash( jec_demo_resolve_links( $raw, $pages, $courses ) ),
			)
		);
	}

	// Reading settings.
	if ( ! empty( $pages['home'] ) ) {
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $pages['home'] );
	}
	if ( ! empty( $pages['blog'] ) ) {
		update_option( 'page_for_posts', $pages['blog'] );
	}
	if ( ! empty( $pages['privacy-policy'] ) ) {
		update_option( 'wp_page_for_privacy_policy', $pages['privacy-policy'] );
	}
	if ( ! empty( $pages['courses'] ) ) {
		set_theme_mod( 'jec_course_base', get_permalink( $pages['courses'] ) );
	}
	if ( ! empty( $pages['contact-us'] ) ) {
		$contact = get_permalink( $pages['contact-us'] );
		foreach ( array( 'header_cta_url', 'enquire_url', 'footer_cta_url' ) as $k ) {
			if ( $overwrite || ! get_theme_mod( 'jec_' . $k ) ) {
				set_theme_mod( 'jec_' . $k, $contact . '#enquiry' );
			}
		}
	}
	if ( ! empty( $pages['admissions'] ) && ( $overwrite || ! get_theme_mod( 'jec_topbar_link' ) ) ) {
		set_theme_mod( 'jec_topbar_link', get_permalink( $pages['admissions'] ) );
	}

	// Menus.
	foreach ( $data['menus']( $pages, $courses, $cats ) as $menu ) {
		jec_demo_menu( $menu['name'], $menu['location'], $menu['items'] );
	}

	// Course sidebar and footer column start empty (WordPress parks its default widgets in the first sidebars).
	$sidebars = get_option( 'sidebars_widgets', array() );
	foreach ( array( 'sidebar-course', 'footer-extra' ) as $sb ) {
		if ( ! empty( $sidebars[ $sb ] ) ) {
			$sidebars['wp_inactive_widgets'] = array_merge( $sidebars['wp_inactive_widgets'] ?? array(), $sidebars[ $sb ] );
			$sidebars[ $sb ]                 = array();
		}
	}
	update_option( 'sidebars_widgets', $sidebars );

	// Remove WordPress sample content.
	foreach ( array( array( 'hello-world', 'post' ), array( 'sample-page', 'page' ) ) as $sample ) {
		$p = get_page_by_path( $sample[0], OBJECT, $sample[1] );
		if ( $p ) {
			wp_delete_post( $p->ID, true );
		}
	}

	update_option( 'jec_demo_imported', time() );
	flush_rewrite_rules();

	return array(
		'pages'   => count( $pages ),
		'courses' => count( $courses ),
		'faqs'    => wp_count_posts( 'jec_faq' )->publish,
	);
}

/* ------------------------------------------------------------------ */
/* Admin screen                                                        */
/* ------------------------------------------------------------------ */

add_action( 'admin_menu', 'jec_demo_admin_menu' );
/**
 * Register the setup page.
 */
function jec_demo_admin_menu() {
	add_theme_page( __( 'Jollity Setup', 'jollity' ), __( 'Jollity Setup', 'jollity' ), 'manage_options', 'jollity-setup', 'jec_demo_admin_page' );
}

/**
 * Setup page.
 */
function jec_demo_admin_page() {
	$result = null;
	if ( isset( $_POST['jec_import'] ) && check_admin_referer( 'jec_import' ) && current_user_can( 'manage_options' ) ) {
		$result = jec_import_demo( ! empty( $_POST['jec_overwrite'] ) );
	}
	$done = get_option( 'jec_demo_imported' );
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Jollity Education — setup', 'jollity' ); ?></h1>
		<?php if ( $result ) : ?>
			<div class="notice notice-success"><p>
				<?php
				/* translators: 1 pages 2 courses 3 faqs */
				echo esc_html( sprintf( __( 'Done: %1$d pages, %2$d courses and %3$d FAQs are ready. Visit the site or edit any page.', 'jollity' ), $result['pages'], $result['courses'], $result['faqs'] ) );
				?>
			</p></div>
		<?php endif; ?>
		<p style="max-width:720px"><?php esc_html_e( 'Import the starter content: pages built from editable section blocks, 16 courses with syllabus and FAQs, testimonials, blog articles, menus, logo and business details. Everything is saved in WordPress so you can edit or delete it from the admin — nothing is hard-coded in the theme.', 'jollity' ); ?></p>
		<?php if ( $done ) : ?>
			<p><strong><?php esc_html_e( 'Last import:', 'jollity' ); ?></strong> <?php echo esc_html( wp_date( get_option( 'date_format' ) . ' ' . get_option( 'time_format' ), (int) $done ) ); ?></p>
		<?php endif; ?>
		<form method="post">
			<?php wp_nonce_field( 'jec_import' ); ?>
			<p><label><input type="checkbox" name="jec_overwrite" value="1"> <?php esc_html_e( 'Overwrite items that already exist (your edits to those items will be replaced)', 'jollity' ); ?></label></p>
			<p><button class="button button-primary button-hero" name="jec_import" value="1"><?php esc_html_e( 'Import starter content', 'jollity' ); ?></button></p>
		</form>
		<h2><?php esc_html_e( 'Where to edit things', 'jollity' ); ?></h2>
		<ul style="list-style:disc;padding-left:20px">
			<li><?php esc_html_e( 'Business details, contact, hours, colours, header/footer text, SEO defaults: Appearance → Customize → Jollity Theme Options.', 'jollity' ); ?></li>
			<li><?php esc_html_e( 'Menus: Appearance → Menus.', 'jollity' ); ?></li>
			<li><?php esc_html_e( 'Page sections: edit any page — every section is a "Jollity sections" block with its settings in the right sidebar.', 'jollity' ); ?></li>
			<li><?php esc_html_e( 'Courses, FAQs, Testimonials, Faculty and Enquiries have their own admin menus.', 'jollity' ); ?></li>
			<li><?php esc_html_e( 'SEO title, description and social image: "SEO & social sharing" box under each page, post and course.', 'jollity' ); ?></li>
		</ul>
	</div>
	<?php
}

add_action( 'admin_notices', 'jec_demo_notice' );
/**
 * Nudge to run setup after activation.
 */
function jec_demo_notice() {
	if ( get_option( 'jec_demo_imported' ) || ! current_user_can( 'manage_options' ) || ( isset( $_GET['page'] ) && 'jollity-setup' === $_GET['page'] ) ) { // phpcs:ignore
		return;
	}
	printf(
		'<div class="notice notice-info"><p>%s <a class="button button-primary" href="%s">%s</a></p></div>',
		esc_html__( 'Jollity Education theme is active. Import the starter pages, courses and settings in one click.', 'jollity' ),
		esc_url( admin_url( 'themes.php?page=jollity-setup' ) ),
		esc_html__( 'Open Jollity Setup', 'jollity' )
	);
}

if ( defined( 'WP_CLI' ) && WP_CLI ) {
	WP_CLI::add_command(
		'jollity import-demo',
		function ( $args, $assoc ) {
			$r = jec_import_demo( ! empty( $assoc['overwrite'] ) );
			WP_CLI::success( sprintf( 'Imported %d pages, %d courses, %d FAQs.', $r['pages'], $r['courses'], $r['faqs'] ) );
		}
	);
}
