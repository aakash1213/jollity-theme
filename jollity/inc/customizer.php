<?php
/**
 * Customizer: every piece of global business content is editable here.
 *
 * @package Jollity
 */

defined( 'ABSPATH' ) || exit;

/**
 * Field definitions: section => [ key => [ label, type, description?, default?, choices? ] ].
 */
function jec_customizer_fields() {
	return array(
		'jec_business' => array(
			'title'  => __( 'Business details', 'jollity' ),
			'fields' => array(
				'biz_name'        => array( __( 'Business name', 'jollity' ), 'text', __( 'Used in schema, footer and llms.txt. Defaults to the Site Title.', 'jollity' ) ),
				'biz_alt_name'    => array( __( 'Alternate name / abbreviation', 'jollity' ), 'text' ),
				'biz_description' => array( __( 'Short business description (1–2 sentences)', 'jollity' ), 'textarea', __( 'Shown in the footer and used as the organisation description for Google and AI search engines.', 'jollity' ) ),
				'affiliation'     => array( __( 'Affiliation / accreditation line', 'jollity' ), 'text', __( 'e.g. Authorised Training Centre of C-DAC (GIST PACE).', 'jollity' ) ),
				'affiliation_url' => array( __( 'Affiliation website URL', 'jollity' ), 'url' ),
				'founded'         => array( __( 'Year founded', 'jollity' ), 'number', __( 'Use {years} in any text to show the years of experience automatically.', 'jollity' ) ),
				'founder'         => array( __( 'Founder / director name', 'jollity' ), 'text' ),
				'knows_about'     => array( __( 'Subjects taught (one per line)', 'jollity' ), 'textarea', __( 'Feeds the schema "knowsAbout" property.', 'jollity' ) ),
			),
		),
		'jec_contact'  => array(
			'title'  => __( 'Contact, location & hours', 'jollity' ),
			'fields' => array(
				'phone'          => array( __( 'Primary phone', 'jollity' ), 'text' ),
				'phone_alt'      => array( __( 'Secondary phone', 'jollity' ), 'text' ),
				'whatsapp'       => array( __( 'WhatsApp number (with country code)', 'jollity' ), 'text' ),
				'email'          => array( __( 'Email (also receives enquiries)', 'jollity' ), 'email' ),
				'street'         => array( __( 'Street address', 'jollity' ), 'textarea' ),
				'locality'       => array( __( 'City / town', 'jollity' ), 'text' ),
				'district'       => array( __( 'District', 'jollity' ), 'text' ),
				'region'         => array( __( 'State', 'jollity' ), 'text' ),
				'region_code'    => array( __( 'State ISO code (e.g. IN-GJ)', 'jollity' ), 'text' ),
				'postal'         => array( __( 'PIN code', 'jollity' ), 'text' ),
				'country'        => array( __( 'Country code (e.g. IN)', 'jollity' ), 'text' ),
				'lat'            => array( __( 'Latitude', 'jollity' ), 'text' ),
				'lng'            => array( __( 'Longitude', 'jollity' ), 'text' ),
				'area_served'    => array( __( 'Areas served (one per line)', 'jollity' ), 'textarea', __( 'Nearby towns and villages your students come from. Used for local SEO.', 'jollity' ) ),
				'hours'          => array( __( 'Opening hours (machine format)', 'jollity' ), 'textarea', __( 'One rule per line, e.g. "Mo-Sa 09:00-21:00". Days: Mo Tu We Th Fr Sa Su.', 'jollity' ) ),
				'hours_display'  => array( __( 'Opening hours (display text)', 'jollity' ), 'text' ),
				'map_embed'      => array( __( 'Google Maps embed URL', 'jollity' ), 'url', __( 'From Google Maps → Share → Embed a map: paste only the src URL.', 'jollity' ) ),
				'gbp_url'        => array( __( 'Google Business Profile URL', 'jollity' ), 'url' ),
				'review_url'     => array( __( '"Write a review" URL', 'jollity' ), 'url' ),
			),
		),
		'jec_trust'    => array(
			'title'  => __( 'Ratings & trust', 'jollity' ),
			'fields' => array(
				'rating'        => array( __( 'Google rating (e.g. 4.8)', 'jollity' ), 'text', __( 'Use {rating} in any text.', 'jollity' ) ),
				'review_count'  => array( __( 'Google review count', 'jollity' ), 'number', __( 'Use {reviews} in any text.', 'jollity' ) ),
				'rating_schema' => array( __( 'Add aggregateRating to organisation schema', 'jollity' ), 'checkbox', __( 'Google does not show star snippets for reviews a business publishes about itself; leave off unless you know you need it.', 'jollity' ), false ),
			),
		),
		'jec_social'   => array(
			'title'  => __( 'Social profiles', 'jollity' ),
			'fields' => array(
				'social_facebook'  => array( 'Facebook URL', 'url' ),
				'social_instagram' => array( 'Instagram URL', 'url' ),
				'social_youtube'   => array( 'YouTube URL', 'url' ),
				'social_linkedin'  => array( 'LinkedIn URL', 'url' ),
				'social_x'         => array( 'X (Twitter) URL', 'url' ),
				'twitter_handle'   => array( __( 'X / Twitter handle (e.g. @jollityedu)', 'jollity' ), 'text' ),
			),
		),
		'jec_header'   => array(
			'title'  => __( 'Header', 'jollity' ),
			'fields' => array(
				'topbar'          => array( __( 'Show top bar', 'jollity' ), 'checkbox', '', true ),
				'topbar_notice'   => array( __( 'Top bar announcement', 'jollity' ), 'text', __( 'e.g. New batches starting this month. Supports {tokens}.', 'jollity' ) ),
				'topbar_link'     => array( __( 'Announcement link', 'jollity' ), 'url' ),
				'header_cta'      => array( __( 'Header button label', 'jollity' ), 'text' ),
				'header_cta_url'  => array( __( 'Header button link', 'jollity' ), 'url' ),
				'sticky_header'   => array( __( 'Sticky header', 'jollity' ), 'checkbox', '', true ),
				'header_search'   => array( __( 'Show search button', 'jollity' ), 'checkbox', '', true ),
			),
		),
		'jec_footer'   => array(
			'title'  => __( 'Footer', 'jollity' ),
			'fields' => array(
				'footer_logo'       => array( __( 'Footer logo (light version)', 'jollity' ), 'image' ),
				'footer_about'      => array( __( 'Footer about text', 'jollity' ), 'textarea', __( 'Leave empty to use the short business description.', 'jollity' ) ),
				'footer_contact_title' => array( __( 'Contact column title', 'jollity' ), 'text' ),
				'footer_cta_title'  => array( __( 'Footer call-to-action title', 'jollity' ), 'text' ),
				'footer_cta_text'   => array( __( 'Footer call-to-action text', 'jollity' ), 'textarea' ),
				'footer_cta_label'  => array( __( 'Footer call-to-action button label', 'jollity' ), 'text' ),
				'footer_cta_url'    => array( __( 'Footer call-to-action button link', 'jollity' ), 'url' ),
				'copyright'         => array( __( 'Copyright text', 'jollity' ), 'text', __( 'Supports {year} and {site}.', 'jollity' ) ),
			),
		),
		'jec_actions'  => array(
			'title'  => __( 'Quick contact buttons', 'jollity' ),
			'fields' => array(
				'whatsapp_float'   => array( __( 'Floating WhatsApp button', 'jollity' ), 'checkbox', '', true ),
				'whatsapp_message' => array( __( 'WhatsApp pre-filled message', 'jollity' ), 'text' ),
				'mobile_bar'       => array( __( 'Sticky mobile action bar (Call / WhatsApp / Enquire)', 'jollity' ), 'checkbox', '', true ),
				'label_call'       => array( __( 'Label: Call', 'jollity' ), 'text' ),
				'label_whatsapp'   => array( __( 'Label: WhatsApp', 'jollity' ), 'text' ),
				'label_enquire'    => array( __( 'Label: Enquire', 'jollity' ), 'text' ),
				'enquire_url'      => array( __( 'Enquire button link', 'jollity' ), 'url' ),
			),
		),
		'jec_courses'  => array(
			'title'  => __( 'Course pages', 'jollity' ),
			'fields' => array(
				'course_base'          => array( __( 'Courses listing page URL (for breadcrumbs)', 'jollity' ), 'url' ),
				'course_cta_title'     => array( __( 'Sidebar enquiry card title', 'jollity' ), 'text' ),
				'course_cta_text'      => array( __( 'Sidebar enquiry card text', 'jollity' ), 'textarea' ),
				'course_cta_label'     => array( __( 'Sidebar button label', 'jollity' ), 'text' ),
				'course_syllabus_title' => array( __( 'Syllabus heading', 'jollity' ), 'text' ),
				'course_highlights_title' => array( __( 'Highlights heading', 'jollity' ), 'text' ),
				'course_careers_title' => array( __( 'Career options heading', 'jollity' ), 'text' ),
				'course_faq_title'     => array( __( 'Course FAQ heading', 'jollity' ), 'text' ),
				'course_related_title' => array( __( 'Related courses heading', 'jollity' ), 'text' ),
				'course_card_cta'      => array( __( 'Course card link label', 'jollity' ), 'text' ),
			),
		),
		'jec_seo'      => array(
			'title'  => __( 'SEO, social sharing & AI search', 'jollity' ),
			'fields' => array(
				'seo_enable'        => array( __( 'Enable built-in SEO (meta, Open Graph, schema)', 'jollity' ), 'checkbox', __( 'Automatically switched off when Yoast, Rank Math, AIOSEO or SEOPress is active (schema for courses & FAQs stays on).', 'jollity' ), true ),
				'title_sep'         => array( __( 'Title separator', 'jollity' ), 'text' ),
				'home_title'        => array( __( 'Home page SEO title', 'jollity' ), 'text' ),
				'home_description'  => array( __( 'Home page meta description', 'jollity' ), 'textarea' ),
				'og_image'          => array( __( 'Default social sharing image (1200×630)', 'jollity' ), 'image' ),
				'verify_google'     => array( __( 'Google Search Console verification code', 'jollity' ), 'text' ),
				'verify_bing'       => array( __( 'Bing Webmaster verification code', 'jollity' ), 'text' ),
				'llms_enable'       => array( __( 'Publish /llms.txt for AI assistants', 'jollity' ), 'checkbox', '', true ),
				'llms_summary'      => array( __( 'llms.txt summary paragraph', 'jollity' ), 'textarea' ),
			),
		),
		'jec_design'   => array(
			'title'  => __( 'Colours & 3D', 'jollity' ),
			'fields' => array(
				'color_primary' => array( __( 'Primary colour', 'jollity' ), 'color', '', '#136469' ),
				'color_accent'  => array( __( 'Accent colour', 'jollity' ), 'color', '', '#29B6BF' ),
				'color_warm'    => array( __( 'Highlight colour (buttons)', 'jollity' ), 'color', '', '#F5A524' ),
				'color_deep'    => array( __( 'Deep background colour', 'jollity' ), 'color', '', '#06292C' ),
				'enable_3d'     => array( __( 'Enable three.js 3D scenes', 'jollity' ), 'checkbox', __( 'Scenes pause off-screen and respect "reduce motion" settings.', 'jollity' ), true ),
			),
		),
	);
}

add_action( 'customize_register', 'jec_customize_register' );
/**
 * Register Customizer panel.
 *
 * @param WP_Customize_Manager $wp_customize Manager.
 */
function jec_customize_register( $wp_customize ) {
	$wp_customize->add_panel(
		'jec_panel',
		array(
			'title'    => __( 'Jollity Theme Options', 'jollity' ),
			'priority' => 25,
		)
	);

	$priority = 10;
	foreach ( jec_customizer_fields() as $section_id => $section ) {
		$wp_customize->add_section(
			$section_id,
			array(
				'title'    => $section['title'],
				'panel'    => 'jec_panel',
				'priority' => $priority += 5,
			)
		);
		foreach ( $section['fields'] as $key => $field ) {
			$label   = $field[0];
			$type    = $field[1];
			$desc    = $field[2] ?? '';
			$default = $field[3] ?? '';
			$setting = 'jec_' . $key;

			$sanitize = 'sanitize_text_field';
			switch ( $type ) {
				case 'textarea':
					$sanitize = 'sanitize_textarea_field';
					break;
				case 'url':
					$sanitize = 'esc_url_raw';
					break;
				case 'email':
					$sanitize = 'sanitize_email';
					break;
				case 'number':
					$sanitize = 'absint';
					break;
				case 'checkbox':
					$sanitize = 'jec_sanitize_checkbox';
					break;
				case 'color':
					$sanitize = 'sanitize_hex_color';
					break;
				case 'image':
					$sanitize = 'absint';
					break;
			}

			$wp_customize->add_setting(
				$setting,
				array(
					'default'           => $default,
					'sanitize_callback' => $sanitize,
					'transport'         => 'refresh',
				)
			);

			$args = array(
				'label'       => $label,
				'description' => $desc,
				'section'     => $section_id,
			);
			if ( 'color' === $type ) {
				$wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, $setting, $args ) );
			} elseif ( 'image' === $type ) {
				$wp_customize->add_control( new WP_Customize_Media_Control( $wp_customize, $setting, array_merge( $args, array( 'mime_type' => 'image' ) ) ) );
			} else {
				$args['type'] = $type;
				$wp_customize->add_control( $setting, $args );
			}
		}
	}

	$wp_customize->get_setting( 'blogname' )->transport = 'postMessage';
}

/**
 * Checkbox sanitizer.
 *
 * @param mixed $value Value.
 */
function jec_sanitize_checkbox( $value ) {
	return ( isset( $value ) && ( true === $value || '1' === $value || 1 === $value || 'on' === $value ) ) ? 1 : 0;
}
