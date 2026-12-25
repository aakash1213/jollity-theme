<?php
/**
 * Schema.org JSON-LD graph: Organization/LocalBusiness, WebSite, WebPage, BreadcrumbList,
 * Course, FAQPage, BlogPosting and ItemList — generated from admin-managed data.
 *
 * @package Jollity
 */

defined( 'ABSPATH' ) || exit;

/**
 * Collect FAQs shown on the current view.
 *
 * @return WP_Post[]
 */
function jec_current_faqs() {
	static $cache = null;
	if ( null !== $cache ) {
		return $cache;
	}
	$faqs   = array();
	$groups = array();
	$post   = is_singular() ? get_post() : null;

	if ( $post && has_blocks( $post ) ) {
		$walk = function ( $blocks ) use ( &$walk, &$groups ) {
			foreach ( $blocks as $b ) {
				if ( 'jec/faq' === $b['blockName'] && ! empty( $b['attrs']['group'] ) ) {
					$groups[] = array( $b['attrs']['group'], (int) ( $b['attrs']['limit'] ?? 0 ) );
				}
				if ( ! empty( $b['innerBlocks'] ) ) {
					$walk( $b['innerBlocks'] );
				}
			}
		};
		$walk( parse_blocks( $post->post_content ) );
	}
	if ( $post && 'jec_course' === $post->post_type && jec_meta( 'faq_group', $post->ID ) ) {
		$groups[] = array( (int) jec_meta( 'faq_group', $post->ID ), 0 );
	}
	if ( is_tax( 'course_category' ) ) {
		$g = (int) get_term_meta( get_queried_object_id(), 'jec_faq_group', true );
		if ( $g ) {
			$groups[] = array( $g, 0 );
		}
	}
	$seen = array();
	foreach ( $groups as $g ) {
		foreach ( jec_get_faqs( $g[0], $g[1] ) as $faq ) {
			if ( ! isset( $seen[ $faq->ID ] ) ) {
				$seen[ $faq->ID ] = true;
				$faqs[]           = $faq;
			}
		}
	}
	$cache = $faqs;
	return $faqs;
}

/**
 * Parse "Mo-Sa 09:00-21:00" lines into OpeningHoursSpecification.
 */
function jec_opening_hours_spec() {
	$days  = array(
		'Mo' => 'Monday',
		'Tu' => 'Tuesday',
		'We' => 'Wednesday',
		'Th' => 'Thursday',
		'Fr' => 'Friday',
		'Sa' => 'Saturday',
		'Su' => 'Sunday',
	);
	$keys  = array_keys( $days );
	$specs = array();
	foreach ( jec_lines( jec_mod( 'hours' ) ) as $line ) {
		if ( ! preg_match( '/^([A-Za-z]{2})(?:-([A-Za-z]{2}))?(?:,([A-Za-z,]+))?\s+(\d{2}:\d{2})-(\d{2}:\d{2})$/', trim( $line ), $m ) ) {
			continue;
		}
		$from = array_search( ucfirst( strtolower( $m[1] ) ), $keys, true );
		$to   = $m[2] ? array_search( ucfirst( strtolower( $m[2] ) ), $keys, true ) : $from;
		if ( false === $from || false === $to ) {
			continue;
		}
		$list = array();
		for ( $i = $from; $i <= $to; $i++ ) {
			$list[] = $days[ $keys[ $i ] ];
		}
		if ( ! empty( $m[3] ) ) {
			foreach ( explode( ',', $m[3] ) as $extra ) {
				$extra = ucfirst( strtolower( trim( $extra ) ) );
				if ( isset( $days[ $extra ] ) ) {
					$list[] = $days[ $extra ];
				}
			}
		}
		$specs[] = array(
			'@type'     => 'OpeningHoursSpecification',
			'dayOfWeek' => $list,
			'opens'     => $m[4],
			'closes'    => $m[5],
		);
	}
	return $specs;
}

/**
 * Human duration → ISO 8601.
 *
 * @param string $text e.g. "3 Months".
 */
function jec_iso_duration( $text ) {
	if ( ! preg_match( '/(\d+(?:\.\d+)?)\s*(year|month|week|day|hour)/i', (string) $text, $m ) ) {
		return '';
	}
	$unit = strtolower( $m[2] );
	$map  = array(
		'year'  => 'Y',
		'month' => 'M',
		'week'  => 'W',
		'day'   => 'D',
	);
	return 'hour' === $unit ? 'PT' . $m[1] . 'H' : 'P' . $m[1] . $map[ $unit ];
}

/**
 * Organisation node (EducationalOrganization + LocalBusiness).
 */
function jec_schema_organization() {
	$home = home_url( '/' );
	$org  = array(
		'@type'       => array( 'EducationalOrganization', 'LocalBusiness' ),
		'@id'         => $home . '#organization',
		'name'        => jec_business_name(),
		'url'         => $home,
		'description' => jec_tokens( jec_mod( 'biz_description', get_bloginfo( 'description' ) ) ),
	);
	if ( jec_mod( 'biz_alt_name' ) ) {
		$org['alternateName'] = jec_mod( 'biz_alt_name' );
	}
	if ( has_custom_logo() ) {
		$logo = wp_get_attachment_image_src( (int) get_theme_mod( 'custom_logo' ), 'full' );
		if ( $logo ) {
			$org['logo']  = array(
				'@type'  => 'ImageObject',
				'@id'    => $home . '#logo',
				'url'    => $logo[0],
				'width'  => $logo[1],
				'height' => $logo[2],
			);
			$org['image'] = array( '@id' => $home . '#logo' );
		}
	}
	if ( jec_mod( 'og_image' ) ) {
		$img = wp_get_attachment_image_url( (int) jec_mod( 'og_image' ), 'full' );
		if ( $img ) {
			$org['image'] = $img;
		}
	}
	if ( jec_mod( 'phone' ) ) {
		$org['telephone'] = jec_mod( 'phone' );
	}
	if ( jec_mod( 'email' ) ) {
		$org['email'] = jec_mod( 'email' );
	}
	if ( jec_mod( 'street' ) || jec_mod( 'locality' ) ) {
		$org['address'] = array_filter(
			array(
				'@type'           => 'PostalAddress',
				'streetAddress'   => preg_replace( '/\s+/', ' ', jec_mod( 'street' ) ),
				'addressLocality' => jec_mod( 'locality' ),
				'addressRegion'   => jec_mod( 'region' ),
				'postalCode'      => jec_mod( 'postal' ),
				'addressCountry'  => jec_mod( 'country', 'IN' ),
			)
		);
	}
	if ( jec_mod( 'lat' ) && jec_mod( 'lng' ) ) {
		$org['geo'] = array(
			'@type'     => 'GeoCoordinates',
			'latitude'  => (float) jec_mod( 'lat' ),
			'longitude' => (float) jec_mod( 'lng' ),
		);
	}
	$hours = jec_opening_hours_spec();
	if ( $hours ) {
		$org['openingHoursSpecification'] = $hours;
	}
	if ( jec_mod( 'gbp_url' ) ) {
		$org['hasMap'] = jec_mod( 'gbp_url' );
	}
	if ( jec_mod( 'founded' ) ) {
		$org['foundingDate'] = (string) jec_mod( 'founded' );
	}
	if ( jec_mod( 'founder' ) ) {
		$org['founder'] = array(
			'@type' => 'Person',
			'name'  => jec_mod( 'founder' ),
		);
	}
	$areas = jec_lines( jec_mod( 'area_served' ) );
	if ( $areas ) {
		$org['areaServed'] = array_map(
			fn( $a ) => array(
				'@type' => 'City',
				'name'  => $a,
			),
			$areas
		);
	}
	$knows = jec_lines( jec_mod( 'knows_about' ) );
	if ( $knows ) {
		$org['knowsAbout'] = $knows;
	}
	if ( jec_mod( 'affiliation' ) ) {
		$org['memberOf'] = array_filter(
			array(
				'@type' => 'Organization',
				'name'  => jec_mod( 'affiliation' ),
				'url'   => jec_mod( 'affiliation_url' ),
			)
		);
	}
	$same = array_values( jec_social_profiles() );
	if ( $same ) {
		$org['sameAs'] = $same;
	}
	if ( jec_mod( 'rating_schema' ) && jec_mod( 'rating' ) && jec_mod( 'review_count' ) ) {
		$org['aggregateRating'] = array(
			'@type'       => 'AggregateRating',
			'ratingValue' => (float) jec_mod( 'rating' ),
			'reviewCount' => (int) jec_mod( 'review_count' ),
			'bestRating'  => 5,
		);
	}
	$org['priceRange'] = '₹₹';

	// Course catalogue.
	$courses = get_posts(
		array(
			'post_type'      => 'jec_course',
			'posts_per_page' => 50,
			'orderby'        => 'menu_order',
			'order'          => 'ASC',
		)
	);
	if ( $courses ) {
		$org['hasOfferCatalog'] = array(
			'@type'           => 'OfferCatalog',
			'name'            => __( 'Computer courses', 'jollity' ),
			'itemListElement' => array_map(
				fn( $c ) => array(
					'@type'       => 'Offer',
					'itemOffered' => array(
						'@type' => 'Course',
						'@id'   => get_permalink( $c ) . '#course',
						'name'  => jec_plain_title( $c ),
						'url'   => get_permalink( $c ),
					),
				),
				$courses
			),
		);
	}
	return $org;
}

/**
 * Course node.
 *
 * @param WP_Post $post Course.
 */
function jec_schema_course( $post ) {
	$home   = home_url( '/' );
	$url    = get_permalink( $post );
	$course = array(
		'@type'            => 'Course',
		'@id'              => $url . '#course',
		'name'             => jec_plain_title( $post ),
		'description'      => jec_plain_excerpt( $post, 300 ),
		'url'              => $url,
		'inLanguage'       => 'en-IN',
		'provider'         => array( '@id' => $home . '#organization' ),
		'isAccessibleForFree' => false,
	);
	if ( jec_meta( 'code', $post->ID ) ) {
		$course['courseCode'] = jec_meta( 'code', $post->ID );
	}
	if ( jec_meta( 'certificate', $post->ID ) ) {
		$course['educationalCredentialAwarded'] = jec_meta( 'certificate', $post->ID );
	}
	if ( jec_meta( 'eligibility', $post->ID ) ) {
		$course['coursePrerequisites'] = jec_meta( 'eligibility', $post->ID );
	}
	if ( jec_meta( 'level', $post->ID ) ) {
		$course['educationalLevel'] = jec_meta( 'level', $post->ID );
	}
	$syllabus = jec_lines( jec_meta( 'syllabus', $post->ID ) );
	if ( $syllabus ) {
		$course['teaches'] = $syllabus;
		$course['syllabusSections'] = array_map(
			fn( $s ) => array(
				'@type' => 'Syllabus',
				'name'  => $s,
			),
			$syllabus
		);
	}
	if ( has_post_thumbnail( $post ) ) {
		$course['image'] = get_the_post_thumbnail_url( $post, 'full' );
	}
	$instance = array(
		'@type'      => 'CourseInstance',
		'courseMode' => 'Onsite',
		'location'   => array(
			'@type'   => 'Place',
			'name'    => jec_business_name(),
			'address' => jec_full_address(),
		),
	);
	$iso = jec_iso_duration( jec_meta( 'duration', $post->ID ) );
	if ( $iso ) {
		$course['timeRequired'] = $iso;
		$instance['courseWorkload'] = $iso;
	}
	if ( jec_meta( 'schedule', $post->ID ) ) {
		$instance['courseSchedule'] = array(
			'@type'       => 'Schedule',
			'description' => jec_meta( 'schedule', $post->ID ),
			'repeatFrequency' => 'Daily',
		);
	}
	$course['hasCourseInstance'] = array( $instance );
	$offer = array(
		'@type'         => 'Offer',
		'category'      => 'Paid',
		'url'           => $url,
		'availability'  => 'https://schema.org/InStock',
		'priceCurrency' => 'INR',
	);
	$fee = preg_replace( '/[^0-9.]/', '', (string) jec_meta( 'fee', $post->ID ) );
	if ( '' !== $fee ) {
		$offer['price'] = (float) $fee;
	} else {
		unset( $offer['priceCurrency'] );
	}
	$course['offers'] = array( $offer );
	return $course;
}

add_action( 'wp_head', 'jec_print_schema', 30 );
/**
 * Print the JSON-LD graph.
 */
function jec_print_schema() {
	if ( is_404() ) {
		return;
	}
	$home     = home_url( '/' );
	$full     = jec_seo_enabled();
	$graph    = array();
	$post     = jec_seo_post();
	$url      = jec_canonical_url();
	$url      = $url ? $url : home_url( add_query_arg( array() ) );
	$faqs     = jec_current_faqs();
	$page_id  = $url . '#webpage';

	if ( $full ) {
		$graph[] = jec_schema_organization();
		$graph[] = array(
			'@type'           => 'WebSite',
			'@id'             => $home . '#website',
			'url'             => $home,
			'name'            => get_bloginfo( 'name' ),
			'description'     => get_bloginfo( 'description' ),
			'publisher'       => array( '@id' => $home . '#organization' ),
			'inLanguage'      => 'en-IN',
			'potentialAction' => array(
				'@type'       => 'SearchAction',
				'target'      => array(
					'@type'       => 'EntryPoint',
					'urlTemplate' => $home . '?s={search_term_string}',
				),
				'query-input' => 'required name=search_term_string',
			),
		);

		// Breadcrumbs.
		$crumbs = jec_breadcrumb_items();
		if ( count( $crumbs ) > 1 ) {
			$list = array();
			foreach ( $crumbs as $i => $c ) {
				$item = array(
					'@type'    => 'ListItem',
					'position' => $i + 1,
					'name'     => wp_strip_all_tags( $c[0] ),
				);
				if ( ! empty( $c[1] ) && ! is_wp_error( $c[1] ) ) {
					$item['item'] = $c[1];
				}
				$list[] = $item;
			}
			$graph[] = array(
				'@type'           => 'BreadcrumbList',
				'@id'             => $url . '#breadcrumb',
				'itemListElement' => $list,
			);
		}

		// WebPage.
		$type = 'WebPage';
		if ( $post ) {
			$chosen = get_post_meta( $post->ID, '_jec_schema_type', true );
			if ( $chosen ) {
				$type = $chosen;
			} elseif ( 'jec_course' === $post->post_type ) {
				$type = 'ItemPage';
			}
		} elseif ( is_archive() || is_home() ) {
			$type = 'CollectionPage';
		} elseif ( is_search() ) {
			$type = 'SearchResultsPage';
		}
		$webpage = array(
			'@type'      => $faqs ? array( $type, 'FAQPage' ) : $type,
			'@id'        => $page_id,
			'url'        => $url,
			'name'       => wp_get_document_title(),
			'description' => jec_meta_description(),
			'isPartOf'   => array( '@id' => $home . '#website' ),
			'about'      => array( '@id' => $home . '#organization' ),
			'inLanguage' => 'en-IN',
			'speakable'  => array(
				'@type'       => 'SpeakableSpecification',
				'cssSelector' => array( 'h1', '.page-banner__subtitle', '.jec-hero__subtitle', '.facts-list' ),
			),
		);
		if ( count( $crumbs ) > 1 ) {
			$webpage['breadcrumb'] = array( '@id' => $url . '#breadcrumb' );
		}
		if ( $post ) {
			$webpage['datePublished'] = get_the_date( 'c', $post );
			$webpage['dateModified']  = get_the_modified_date( 'c', $post );
		}
		$img = jec_social_image();
		if ( $img ) {
			$webpage['primaryImageOfPage'] = array(
				'@type' => 'ImageObject',
				'url'   => $img[0],
			);
		}
		if ( $faqs ) {
			$webpage['mainEntity'] = jec_schema_faq_entities( $faqs );
		}
		if ( $post && 'jec_course' === $post->post_type ) {
			$webpage['mainEntity'] = array_merge( array( array( '@id' => get_permalink( $post ) . '#course' ) ), $webpage['mainEntity'] ?? array() );
		}
		$graph[] = $webpage;

		// Blog posts.
		if ( is_singular( 'post' ) ) {
			$article = array(
				'@type'            => 'BlogPosting',
				'@id'              => $url . '#article',
				'headline'         => jec_plain_title( $post ),
				'description'      => jec_meta_description(),
				'datePublished'    => get_the_date( 'c', $post ),
				'dateModified'     => get_the_modified_date( 'c', $post ),
				'mainEntityOfPage' => array( '@id' => $page_id ),
				'author'           => array(
					'@type' => 'Person',
					'name'  => get_the_author_meta( 'display_name', $post->post_author ),
					'url'   => get_author_posts_url( $post->post_author ),
				),
				'publisher'        => array( '@id' => $home . '#organization' ),
				'inLanguage'       => 'en-IN',
				'wordCount'        => str_word_count( wp_strip_all_tags( $post->post_content ) ),
			);
			if ( $img ) {
				$article['image'] = $img[0];
			}
			$graph[] = $article;
		}

		// Item list of courses on pages that display them.
		$listed = jec_listed_courses();
		if ( $listed ) {
			$graph[] = array(
				'@type'           => 'ItemList',
				'@id'             => $url . '#courselist',
				'name'            => __( 'Courses', 'jollity' ),
				'itemListElement' => array_map(
					fn( $c, $i ) => array(
						'@type'    => 'ListItem',
						'position' => $i + 1,
						'url'      => get_permalink( $c ),
						'name'     => jec_plain_title( $c ),
					),
					$listed,
					array_keys( $listed )
				),
			);
		}
	} elseif ( $faqs ) {
		// An SEO plugin handles the main graph: add only FAQ data.
		$graph[] = array(
			'@type'      => 'FAQPage',
			'@id'        => $url . '#faq',
			'mainEntity' => jec_schema_faq_entities( $faqs ),
		);
	}

	if ( is_singular( 'jec_course' ) ) {
		$graph[] = jec_schema_course( $post ? $post : get_post() );
	}

	$graph = apply_filters( 'jec_schema_graph', $graph );
	if ( ! $graph ) {
		return;
	}
	echo '<script type="application/ld+json">' . wp_json_encode(
		array(
			'@context' => 'https://schema.org',
			'@graph'   => $graph,
		),
		JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG
	) . "</script>\n";
}

/**
 * FAQ Question entities.
 *
 * @param WP_Post[] $faqs FAQs.
 */
function jec_schema_faq_entities( $faqs ) {
	return array_map(
		fn( $f ) => array(
			'@type'          => 'Question',
			'name'           => wp_strip_all_tags( jec_tokens( jec_plain_title( $f ) ) ),
			'acceptedAnswer' => array(
				'@type' => 'Answer',
				'text'  => trim( wp_strip_all_tags( jec_tokens( $f->post_content ) ) ),
			),
		),
		$faqs
	);
}

/**
 * Courses listed by a course grid block or category archive on this view.
 *
 * @return WP_Post[]
 */
function jec_listed_courses() {
	if ( is_tax( 'course_category' ) ) {
		global $wp_query;
		return $wp_query->posts;
	}
	$post = is_singular( 'page' ) ? get_post() : null;
	if ( ! $post || ! has_block( 'jec/courses', $post ) ) {
		return array();
	}
	foreach ( parse_blocks( $post->post_content ) as $b ) {
		if ( 'jec/courses' === $b['blockName'] ) {
			$args = array(
				'post_type'      => 'jec_course',
				'posts_per_page' => ! empty( $b['attrs']['number'] ) ? (int) $b['attrs']['number'] : ( isset( $b['attrs']['number'] ) ? -1 : 6 ),
				'orderby'        => array( 'menu_order' => 'ASC', 'title' => 'ASC' ),
			);
			if ( ! empty( $b['attrs']['category'] ) ) {
				$args['tax_query'] = array( array( 'taxonomy' => 'course_category', 'terms' => (int) $b['attrs']['category'] ) ); // phpcs:ignore
			}
			return get_posts( $args );
		}
	}
	return array();
}
