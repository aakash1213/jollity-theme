<?php
/**
 * Render callbacks for the theme's dynamic blocks.
 *
 * @package Jollity
 */

defined( 'ABSPATH' ) || exit;

/**
 * Format a title: escape, apply tokens and turn *word* into a highlight span.
 *
 * @param string $text Title.
 */
function jec_format_title( $text ) {
	$text = esc_html( jec_tokens( (string) $text ) );
	$text = preg_replace( '/\*(.+?)\*/u', '<span class="hl">$1</span>', $text );
	return nl2br( $text, false );
}

/**
 * Open a section wrapper.
 *
 * @param string $name    Block slug.
 * @param array  $a       Attributes.
 * @param array  $classes Extra classes.
 * @param string $extra   Extra attributes HTML.
 */
function jec_section_open( $name, $a, $classes = array(), $extra = '' ) {
	$bg  = $a['background'] ?? 'none';
	$id  = ! empty( $a['anchor_id'] ) ? ' id="' . esc_attr( sanitize_title( $a['anchor_id'] ) ) . '"' : '';
	$cls = array_merge( array( 'jec-section', 'jec-' . $name, 'bg-' . $bg ), $classes );
	return '<section class="' . jec_classes( $cls ) . '"' . $id . $extra . '>';
}

/**
 * Section heading block.
 *
 * @param array  $a     Attributes.
 * @param string $tag   Heading tag.
 * @param string $extra Extra class.
 */
function jec_section_heading( $a, $tag = 'h2', $extra = '' ) {
	if ( empty( $a['eyebrow'] ) && empty( $a['title'] ) && empty( $a['subtitle'] ) ) {
		return '';
	}
	$align = ( $a['align'] ?? 'center' ) === 'left' ? 'left' : 'center';
	$out   = '<header class="section-head section-head--' . $align . ' ' . esc_attr( $extra ) . '" data-reveal>';
	if ( ! empty( $a['eyebrow'] ) ) {
		$out .= '<span class="eyebrow">' . esc_html( jec_tokens( $a['eyebrow'] ) ) . '</span>';
	}
	if ( ! empty( $a['title'] ) ) {
		$out .= '<' . $tag . ' class="section-title">' . jec_format_title( $a['title'] ) . '</' . $tag . '>';
	}
	if ( ! empty( $a['subtitle'] ) ) {
		$out .= '<p class="section-subtitle">' . jec_inline( $a['subtitle'] ) . '</p>';
	}
	return $out . '</header>';
}

/**
 * Button markup.
 *
 * @param string $label Label.
 * @param string $url   URL.
 * @param string $style primary|ghost|light|warm.
 * @param string $icon  Icon.
 */
function jec_button( $label, $url, $style = 'primary', $icon = 'arrow-right' ) {
	if ( empty( $label ) || empty( $url ) ) {
		return '';
	}
	$external = 0 === strpos( $url, 'http' ) && false === strpos( $url, wp_parse_url( home_url(), PHP_URL_HOST ) );
	return sprintf(
		'<a class="btn btn--%1$s" href="%2$s"%3$s><span>%4$s</span>%5$s</a>',
		esc_attr( $style ),
		esc_url( jec_tokens( $url ) ),
		$external ? ' target="_blank" rel="noopener"' : '',
		esc_html( jec_tokens( $label ) ),
		$icon ? jec_icon( $icon, array( 'size' => 18 ) ) : ''
	);
}

/**
 * Editor-only placeholder when a block has no content.
 *
 * @param string $msg Message.
 */
function jec_empty_notice( $msg = '' ) {
	if ( ! ( defined( 'REST_REQUEST' ) && REST_REQUEST ) ) {
		return '';
	}
	$msg = $msg ? $msg : __( 'This section is empty — add content in the block settings sidebar.', 'jollity' );
	return '<div class="jec-empty-notice">' . esc_html( $msg ) . '</div>';
}

/**
 * Tick list from lines.
 *
 * @param string $text Lines.
 */
function jec_tick_list( $text ) {
	$lines = jec_lines( $text );
	if ( ! $lines ) {
		return '';
	}
	$out = '<ul class="tick-list">';
	foreach ( $lines as $line ) {
		$out .= '<li>' . jec_icon( 'check', array( 'size' => 16 ) ) . '<span>' . jec_inline( $line ) . '</span></li>';
	}
	return $out . '</ul>';
}

/* ------------------------------------------------------------------ */

/**
 * Hero.
 *
 * @param array $a Attributes.
 */
function jec_render_hero( $a ) {
	$chips = is_array( $a['chips'] ?? null ) ? $a['chips'] : array();
	ob_start();
	?>
	<section class="jec-hero">
		<div class="jec-hero__bg" aria-hidden="true"><span class="orb orb--1"></span><span class="orb orb--2"></span><span class="grid-lines"></span></div>
		<div class="container jec-hero__grid">
			<div class="jec-hero__content">
				<?php if ( ! empty( $a['eyebrow'] ) ) : ?>
					<span class="hero-badge"><span class="pulse-dot" aria-hidden="true"></span><?php echo esc_html( jec_tokens( $a['eyebrow'] ) ); ?></span>
				<?php endif; ?>
				<?php if ( ! empty( $a['title'] ) ) : ?>
					<h1 class="jec-hero__title"><?php echo jec_format_title( $a['title'] ); // phpcs:ignore ?></h1>
				<?php endif; ?>
				<?php if ( ! empty( $a['subtitle'] ) ) : ?>
					<p class="jec-hero__subtitle"><?php echo jec_inline( $a['subtitle'] ); // phpcs:ignore ?></p>
				<?php endif; ?>
				<div class="btn-row">
					<?php
					echo jec_button( $a['btn1_label'] ?? '', $a['btn1_url'] ?? '', 'warm' ); // phpcs:ignore
					echo jec_button( $a['btn2_label'] ?? '', $a['btn2_url'] ?? '', 'ghost', 'play' ); // phpcs:ignore
					?>
				</div>
				<?php if ( ! empty( $a['show_search'] ) ) : ?>
					<form class="hero-search" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
						<label class="screen-reader-text" for="hero-search-input"><?php esc_html_e( 'Search courses', 'jollity' ); ?></label>
						<?php echo jec_icon( 'search', array( 'size' => 20 ) ); // phpcs:ignore ?>
						<input id="hero-search-input" type="search" name="s" placeholder="<?php echo esc_attr( jec_tokens( $a['search_placeholder'] ?? '' ) ); ?>">
						<input type="hidden" name="post_type" value="jec_course">
						<button type="submit" class="btn btn--primary"><span><?php esc_html_e( 'Search', 'jollity' ); ?></span></button>
					</form>
				<?php endif; ?>
				<?php if ( ! empty( $a['trust_text'] ) ) : ?>
					<div class="hero-trust">
						<?php if ( jec_mod( 'rating' ) ) : ?>
							<?php echo jec_stars( jec_mod( 'rating' ) ); // phpcs:ignore ?>
						<?php endif; ?>
						<span><?php echo jec_inline( $a['trust_text'] ); // phpcs:ignore ?></span>
					</div>
				<?php endif; ?>
			</div>
			<div class="jec-hero__visual">
				<?php if ( ! empty( $a['image'] ) ) : ?>
					<div class="hero-image"><?php echo jec_media_img( $a['image'], 'large', array( 'loading' => 'eager', 'fetchpriority' => 'high' ) ); // phpcs:ignore ?></div>
				<?php else : ?>
					<div class="scene scene--hero" data-jec-scene="<?php echo esc_attr( $a['scene'] ?? 'hero' ); ?>" aria-hidden="true">
						<div class="scene__fallback"><span></span><span></span><span></span></div>
					</div>
				<?php endif; ?>
				<?php foreach ( array_slice( $chips, 0, 4 ) as $i => $chip ) : ?>
					<?php
					if ( empty( $chip['label'] ) ) {
						continue;
					}
					?>
					<div class="float-chip float-chip--<?php echo (int) $i + 1; ?>">
						<?php if ( ! empty( $chip['icon'] ) ) : ?>
							<span class="float-chip__icon"><?php echo jec_icon( $chip['icon'], array( 'size' => 20 ) ); // phpcs:ignore ?></span>
						<?php endif; ?>
						<span class="float-chip__text"><strong><?php echo esc_html( jec_tokens( $chip['label'] ) ); ?></strong>
						<?php if ( ! empty( $chip['sub'] ) ) : ?>
							<small><?php echo esc_html( jec_tokens( $chip['sub'] ) ); ?></small>
						<?php endif; ?></span>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
	</section>
	<?php
	return ob_get_clean();
}

/**
 * Stats counters.
 *
 * @param array $a Attributes.
 */
function jec_render_stats( $a ) {
	$items = is_array( $a['items'] ?? null ) ? $a['items'] : array();
	if ( ! $items ) {
		return jec_empty_notice();
	}
	$out = jec_section_open( 'stats', $a, array( ! empty( $a['scene'] ) ? 'has-scene' : '' ) );
	if ( ! empty( $a['scene'] ) ) {
		$out .= '<div class="scene scene--wave" data-jec-scene="wave" aria-hidden="true"></div>';
	}
	$out .= '<div class="container"><div class="stats-grid">';
	foreach ( $items as $item ) {
		$value = trim( jec_tokens( (string) ( $item['value'] ?? '' ) ) );
		if ( '' === $value && empty( $item['label'] ) ) {
			continue;
		}
		$numeric = is_numeric( $value );
		$out    .= '<div class="stat" data-reveal>';
		if ( ! empty( $item['icon'] ) ) {
			$out .= '<span class="stat__icon">' . jec_icon( $item['icon'], array( 'size' => 26 ) ) . '</span>';
		}
		$out .= sprintf(
			'<p class="stat__value"><span %1$s>%2$s</span><span class="stat__suffix">%3$s</span></p>',
			$numeric ? 'data-count="' . esc_attr( $value ) . '"' : '',
			esc_html( $value ),
			esc_html( jec_tokens( $item['suffix'] ?? '' ) )
		);
		$out .= '<p class="stat__label">' . esc_html( jec_tokens( $item['label'] ?? '' ) ) . '</p></div>';
	}
	return $out . '</div></div></section>';
}

/**
 * Marquee ticker.
 *
 * @param array $a Attributes.
 */
function jec_render_marquee( $a ) {
	if ( 'courses' === ( $a['source'] ?? 'manual' ) ) {
		$items = wp_list_pluck( get_posts( array( 'post_type' => 'jec_course', 'posts_per_page' => 20, 'orderby' => 'menu_order', 'order' => 'ASC' ) ), 'post_title' );
	} else {
		$items = jec_lines( $a['items'] ?? '' );
	}
	if ( ! $items ) {
		return jec_empty_notice();
	}
	$row = '';
	foreach ( $items as $item ) {
		$row .= '<li>' . jec_icon( 'sparkles', array( 'size' => 18 ) ) . '<span>' . esc_html( jec_tokens( $item ) ) . '</span></li>';
	}
	return sprintf(
		'<div class="jec-marquee jec-marquee--%1$s" role="region" aria-label="%2$s"><div class="jec-marquee__track"><ul>%3$s</ul><ul aria-hidden="true">%3$s</ul></div></div>',
		esc_attr( $a['style'] ?? 'brand' ),
		esc_attr__( 'Highlights', 'jollity' ),
		$row
	);
}

/**
 * Course categories.
 *
 * @param array $a Attributes.
 */
function jec_render_categories( $a ) {
	$terms = get_terms(
		array(
			'taxonomy'   => 'course_category',
			'hide_empty' => true,
			'orderby'    => 'term_order',
		)
	);
	if ( is_wp_error( $terms ) || ! $terms ) {
		return jec_empty_notice( __( 'Add course categories and assign courses to them.', 'jollity' ) );
	}
	$out  = jec_section_open( 'categories', $a );
	$out .= '<div class="container">' . jec_section_heading( $a ) . '<div class="cat-grid">';
	foreach ( $terms as $i => $term ) {
		$icon = get_term_meta( $term->term_id, 'jec_icon', true );
		$out .= sprintf(
			'<a class="cat-card" href="%1$s" data-reveal style="--d:%6$sms"><span class="cat-card__icon">%2$s</span><span class="cat-card__name">%3$s</span><span class="cat-card__count">%4$s %5$s</span><span class="cat-card__arrow">%7$s</span></a>',
			esc_url( get_term_link( $term ) ),
			jec_icon( $icon ? $icon : 'book-open', array( 'size' => 28 ) ),
			esc_html( $term->name ),
			(int) $term->count,
			esc_html( jec_tokens( 1 === (int) $term->count && ! empty( $a['count_label_one'] ) ? $a['count_label_one'] : ( $a['count_label'] ?? '' ) ) ),
			(int) ( $i * 60 ),
			jec_icon( 'arrow-up-right', array( 'size' => 18 ) )
		);
	}
	return $out . '</div></div></section>';
}

/**
 * Courses grid.
 *
 * @param array $a Attributes.
 */
function jec_render_courses( $a ) {
	$args = array(
		'post_type'      => 'jec_course',
		'posts_per_page' => ! empty( $a['number'] ) ? (int) $a['number'] : -1,
		'orderby'        => array( 'menu_order' => 'ASC', 'title' => 'ASC' ),
		'no_found_rows'  => true,
	);
	if ( ! empty( $a['category'] ) ) {
		$args['tax_query'] = array( array( 'taxonomy' => 'course_category', 'terms' => (int) $a['category'] ) ); // phpcs:ignore
	}
	if ( ! empty( $a['featured_only'] ) ) {
		$args['meta_query'] = array( array( 'key' => '_jec_featured', 'value' => '1' ) ); // phpcs:ignore
	}
	$courses = get_posts( $args );
	if ( ! $courses ) {
		return jec_empty_notice( __( 'No courses yet — add them under Courses in the admin menu.', 'jollity' ) );
	}

	$out  = jec_section_open( 'courses', $a );
	$out .= '<div class="container">' . jec_section_heading( $a );

	if ( ! empty( $a['show_filter'] ) && empty( $a['category'] ) ) {
		$cats = array();
		foreach ( $courses as $c ) {
			$terms = get_the_terms( $c, 'course_category' );
			if ( $terms && ! is_wp_error( $terms ) ) {
				foreach ( $terms as $t ) {
					$cats[ $t->slug ] = $t->name;
				}
			}
		}
		if ( count( $cats ) > 1 ) {
			$out .= '<div class="filter-tabs" role="toolbar" aria-label="' . esc_attr__( 'Filter courses by category', 'jollity' ) . '">';
			$all  = ! empty( $a['all_label'] ) ? jec_tokens( $a['all_label'] ) : __( 'All', 'jollity' );
			$out .= '<button type="button" class="filter-tab is-active" data-filter="*" aria-pressed="true">' . esc_html( $all ) . '</button>';
			foreach ( $cats as $slug => $name ) {
				$out .= '<button type="button" class="filter-tab" data-filter="' . esc_attr( $slug ) . '" aria-pressed="false">' . esc_html( $name ) . '</button>';
			}
			$out .= '</div>';
		}
	}

	$out .= '<div class="course-grid" data-filter-grid>';
	foreach ( $courses as $c ) {
		$out .= jec_course_card( $c );
	}
	$out .= '</div>';
	if ( ! empty( $a['btn_label'] ) ) {
		$out .= '<div class="section-foot">' . jec_button( $a['btn_label'], $a['btn_url'] ?? '', 'primary' ) . '</div>';
	}
	return $out . '</div></section>';
}

/**
 * About block.
 *
 * @param array $a Attributes.
 */
function jec_render_about( $a ) {
	$out  = jec_section_open( 'about', $a, array( ! empty( $a['reverse'] ) ? 'is-reversed' : '' ) );
	$out .= '<div class="container about-grid"><div class="about-media" data-reveal>';
	if ( ! empty( $a['image'] ) ) {
		$out .= '<div class="about-media__main">' . jec_media_img( $a['image'], 'large' ) . '</div>';
		if ( ! empty( $a['image2'] ) ) {
			$out .= '<div class="about-media__small">' . jec_media_img( $a['image2'], 'medium_large' ) . '</div>';
		}
	} else {
		$out .= '<div class="about-media__scene"><div class="scene scene--orb" data-jec-scene="orb" aria-hidden="true"><div class="scene__fallback"><span></span><span></span><span></span></div></div></div>';
	}
	if ( ! empty( $a['badge_value'] ) ) {
		$out .= '<div class="exp-badge"><strong>' . esc_html( jec_tokens( $a['badge_value'] ) ) . '</strong><span>' . esc_html( jec_tokens( $a['badge_label'] ?? '' ) ) . '</span></div>';
	}
	$out .= '</div><div class="about-content" data-reveal>';
	$out .= jec_section_heading( array_merge( $a, array( 'align' => 'left', 'subtitle' => '' ) ) );
	$out .= '<div class="prose">' . jec_paragraphs( $a['content'] ?? '' ) . '</div>';
	$out .= jec_tick_list( $a['points'] ?? '' );
	if ( ! empty( $a['btn_label'] ) ) {
		$out .= '<div class="btn-row">' . jec_button( $a['btn_label'], $a['btn_url'] ?? '', 'primary' ) . '</div>';
	}
	return $out . '</div></div></section>';
}

/**
 * Feature cards.
 *
 * @param array $a Attributes.
 */
function jec_render_features( $a ) {
	$items = is_array( $a['items'] ?? null ) ? $a['items'] : array();
	if ( ! $items ) {
		return jec_empty_notice();
	}
	$out  = jec_section_open( 'features', $a );
	$out .= '<div class="container">' . jec_section_heading( $a );
	$out .= '<div class="feature-grid cols-' . esc_attr( $a['columns'] ?? '3' ) . ' feature-grid--' . esc_attr( $a['style'] ?? 'cards' ) . '">';
	foreach ( $items as $i => $item ) {
		if ( empty( $item['title'] ) ) {
			continue;
		}
		$tag  = ! empty( $item['url'] ) ? 'a' : 'div';
		$href = ! empty( $item['url'] ) ? ' href="' . esc_url( $item['url'] ) . '"' : '';
		$out .= '<' . $tag . $href . ' class="feature-card" data-reveal style="--d:' . (int) ( ( $i % 4 ) * 70 ) . 'ms">';
		if ( ! empty( $item['icon'] ) ) {
			$out .= '<span class="feature-card__icon">' . jec_icon( $item['icon'], array( 'size' => 26 ) ) . '</span>';
		}
		$out .= '<h3 class="feature-card__title">' . esc_html( jec_tokens( $item['title'] ) ) . '</h3>';
		if ( ! empty( $item['text'] ) ) {
			$out .= '<p class="feature-card__text">' . jec_inline( $item['text'] ) . '</p>';
		}
		$out .= '</' . $tag . '>';
	}
	return $out . '</div></div></section>';
}

/**
 * Process steps.
 *
 * @param array $a Attributes.
 */
function jec_render_process( $a ) {
	$items = is_array( $a['items'] ?? null ) ? $a['items'] : array();
	if ( ! $items ) {
		return jec_empty_notice();
	}
	$out  = jec_section_open( 'process', $a );
	$out .= '<div class="container">' . jec_section_heading( $a ) . '<ol class="process-list">';
	foreach ( $items as $i => $item ) {
		if ( empty( $item['title'] ) ) {
			continue;
		}
		$out .= '<li class="process-step" data-reveal style="--d:' . (int) ( $i * 90 ) . 'ms"><span class="process-step__num">' . sprintf( '%02d', $i + 1 ) . '</span>';
		if ( ! empty( $item['icon'] ) ) {
			$out .= '<span class="process-step__icon">' . jec_icon( $item['icon'], array( 'size' => 26 ) ) . '</span>';
		}
		$out .= '<h3>' . esc_html( jec_tokens( $item['title'] ) ) . '</h3><p>' . jec_inline( $item['text'] ?? '' ) . '</p></li>';
	}
	return $out . '</ol></div></section>';
}

/**
 * Testimonials slider.
 *
 * @param array $a Attributes.
 */
function jec_render_testimonials( $a ) {
	$items = get_posts(
		array(
			'post_type'      => 'jec_testimonial',
			'posts_per_page' => ! empty( $a['number'] ) ? (int) $a['number'] : -1,
			'orderby'        => array( 'menu_order' => 'ASC', 'date' => 'DESC' ),
		)
	);
	if ( ! $items ) {
		return jec_empty_notice( __( 'Add testimonials under Testimonials in the admin menu.', 'jollity' ) );
	}
	$out  = jec_section_open( 'testimonials', $a );
	$out .= '<div class="container"><div class="testi-head">' . jec_section_heading( array_merge( $a, array( 'align' => 'left' ) ) );
	if ( ! empty( $a['show_badge'] ) && jec_mod( 'rating' ) ) {
		$out .= '<div class="rating-badge" data-reveal><span class="rating-badge__g">' . jec_icon( 'google', array( 'size' => 28 ) ) . '</span><div><strong class="rating-badge__score">' . esc_html( jec_mod( 'rating' ) ) . '</strong>' . jec_stars( jec_mod( 'rating' ) ) . '<p>' . esc_html( jec_tokens( $a['badge_text'] ?? '' ) ) . '</p>';
		if ( jec_mod( 'gbp_url' ) && ! empty( $a['badge_link'] ) ) {
			$out .= '<a href="' . esc_url( jec_mod( 'gbp_url' ) ) . '" target="_blank" rel="noopener">' . esc_html( $a['badge_link'] ) . '</a>';
		}
		$out .= '</div></div>';
	}
	$out .= '</div><div class="slider" data-slider><div class="slider__track" tabindex="0" role="region" aria-label="' . esc_attr__( 'Student reviews', 'jollity' ) . '">';
	foreach ( $items as $t ) {
		$rating = (float) jec_meta( 't_rating', $t->ID );
		$role   = jec_meta( 't_role', $t->ID );
		$source = jec_meta( 't_source', $t->ID );
		$name   = get_the_title( $t );
		$out   .= '<figure class="testi-card">' . jec_icon( 'quote', array( 'size' => 30, 'class' => 'testi-card__quote' ) );
		if ( $rating ) {
			$out .= jec_stars( $rating );
		}
		$out .= '<blockquote>' . wp_kses_post( wpautop( $t->post_content ) ) . '</blockquote><figcaption>';
		$out .= has_post_thumbnail( $t ) ? get_the_post_thumbnail( $t, 'thumbnail', array( 'class' => 'testi-card__avatar', 'alt' => '' ) ) : '<span class="testi-card__avatar testi-card__avatar--initial" aria-hidden="true">' . esc_html( mb_substr( $name, 0, 1 ) ) . '</span>';
		$out .= '<span><strong>' . esc_html( $name ) . '</strong>';
		$sub  = trim( implode( ' · ', array_filter( array( $role, $source ) ) ) );
		if ( $sub ) {
			$out .= '<small>' . esc_html( $sub ) . '</small>';
		}
		$out .= '</span></figcaption></figure>';
	}
	$out .= '</div><div class="slider__nav"><button type="button" class="slider__btn" data-dir="-1" aria-label="' . esc_attr__( 'Previous', 'jollity' ) . '">' . jec_icon( 'chevron-left' ) . '</button><button type="button" class="slider__btn" data-dir="1" aria-label="' . esc_attr__( 'Next', 'jollity' ) . '">' . jec_icon( 'chevron-right' ) . '</button></div></div>';
	return $out . '</div></section>';
}

/**
 * Faculty.
 *
 * @param array $a Attributes.
 */
function jec_render_faculty( $a ) {
	$items = get_posts(
		array(
			'post_type'      => 'jec_faculty',
			'posts_per_page' => ! empty( $a['number'] ) ? (int) $a['number'] : -1,
			'orderby'        => array( 'menu_order' => 'ASC', 'title' => 'ASC' ),
		)
	);
	if ( ! $items ) {
		return jec_empty_notice( __( 'Add faculty members under Faculty in the admin menu.', 'jollity' ) );
	}
	$out  = jec_section_open( 'faculty', $a );
	$out .= '<div class="container">' . jec_section_heading( $a ) . '<div class="faculty-grid">';
	foreach ( $items as $f ) {
		$out .= '<article class="faculty-card" data-reveal><div class="faculty-card__media">';
		$out .= has_post_thumbnail( $f ) ? get_the_post_thumbnail( $f, 'jec-square', array( 'alt' => get_the_title( $f ) ) ) : '<span class="faculty-card__initial">' . esc_html( mb_substr( get_the_title( $f ), 0, 1 ) ) . '</span>';
		$out .= '</div><h3>' . esc_html( get_the_title( $f ) ) . '</h3>';
		$role = jec_meta( 'f_role', $f->ID );
		if ( $role ) {
			$out .= '<p class="faculty-card__role">' . esc_html( $role ) . '</p>';
		}
		$meta = array_filter( array( jec_meta( 'f_experience', $f->ID ), jec_meta( 'f_subjects', $f->ID ) ) );
		if ( $meta ) {
			$out .= '<p class="faculty-card__meta">' . esc_html( implode( ' · ', $meta ) ) . '</p>';
		}
		$out .= '</article>';
	}
	return $out . '</div></div></section>';
}

/**
 * FAQ block.
 *
 * @param array $a Attributes.
 */
function jec_render_faq( $a ) {
	$faqs = jec_get_faqs( $a['group'] ?? '', (int) ( $a['limit'] ?? 0 ) );
	if ( ! $faqs ) {
		return jec_empty_notice( __( 'Choose an FAQ group with questions in the block settings.', 'jollity' ) );
	}
	$split = 'split' === ( $a['layout'] ?? 'split' );
	$out   = jec_section_open( 'faq', $a, array( $split ? 'is-split' : 'is-stack' ) );
	$out  .= '<div class="container faq-wrap">';
	$out  .= '<div class="faq-wrap__head">' . jec_section_heading( $split ? array_merge( $a, array( 'align' => 'left' ) ) : $a );
	if ( ! empty( $a['btn_label'] ) ) {
		$out .= '<div class="btn-row">' . jec_button( $a['btn_label'], $a['btn_url'] ?? '', 'primary', 'phone' ) . '</div>';
	}
	$out .= '</div><div class="faq-wrap__list" data-reveal>' . jec_faq_list( $faqs ) . '</div>';
	return $out . '</div></section>';
}

/**
 * CTA band.
 *
 * @param array $a Attributes.
 */
function jec_render_cta( $a ) {
	if ( empty( $a['title'] ) ) {
		return jec_empty_notice();
	}
	$id  = ! empty( $a['anchor_id'] ) ? ' id="' . esc_attr( sanitize_title( $a['anchor_id'] ) ) . '"' : '';
	$out = '<section class="jec-section jec-cta"' . $id . '><div class="container"><div class="cta-box" data-reveal>';
	if ( ! empty( $a['scene'] ) ) {
		$out .= '<div class="scene scene--cta" data-jec-scene="orb" aria-hidden="true"></div>';
	}
	$out .= '<div class="cta-box__content">';
	if ( ! empty( $a['eyebrow'] ) ) {
		$out .= '<span class="eyebrow eyebrow--light">' . esc_html( jec_tokens( $a['eyebrow'] ) ) . '</span>';
	}
	$out .= '<h2 class="cta-box__title">' . jec_format_title( $a['title'] ) . '</h2>';
	if ( ! empty( $a['text'] ) ) {
		$out .= '<p class="cta-box__text">' . jec_inline( $a['text'] ) . '</p>';
	}
	$out .= '<div class="btn-row">' . jec_button( $a['btn1_label'] ?? '', $a['btn1_url'] ?? '', 'warm' ) . jec_button( $a['btn2_label'] ?? '', $a['btn2_url'] ?? '', 'light', 'phone' ) . '</div>';
	return $out . '</div></div></div></section>';
}

/**
 * Enquiry form block.
 *
 * @param array $a Attributes.
 */
function jec_render_inquiry( $a ) {
	$out  = jec_section_open( 'inquiry', $a );
	$out .= '<div class="container inquiry-grid"><div class="inquiry-info" data-reveal>' . jec_section_heading( array_merge( $a, array( 'align' => 'left' ) ) );
	$out .= jec_tick_list( $a['points'] ?? '' );
	if ( ! empty( $a['show_contact'] ) ) {
		$out .= jec_contact_mini();
	}
	$out .= '</div><div class="inquiry-card" data-reveal>' . jec_inquiry_form( $a ) . '</div></div></section>';
	return $out;
}

/**
 * Compact contact list.
 */
function jec_contact_mini() {
	$rows = array();
	if ( jec_mod( 'phone' ) ) {
		$rows[] = '<li>' . jec_icon( 'phone', array( 'size' => 20 ) ) . '<a href="' . esc_url( jec_tel( jec_mod( 'phone' ) ) ) . '">' . esc_html( jec_mod( 'phone' ) ) . '</a></li>';
	}
	if ( jec_whatsapp_url() ) {
		$rows[] = '<li>' . jec_icon( 'whatsapp', array( 'size' => 20 ) ) . '<a href="' . esc_url( jec_whatsapp_url() ) . '" target="_blank" rel="noopener">' . esc_html( jec_mod( 'label_whatsapp', 'WhatsApp' ) ) . '</a></li>';
	}
	if ( jec_mod( 'street' ) ) {
		$rows[] = '<li>' . jec_icon( 'map-pin', array( 'size' => 20 ) ) . '<span>' . esc_html( jec_full_address() ) . '</span></li>';
	}
	if ( jec_mod( 'hours_display' ) ) {
		$rows[] = '<li>' . jec_icon( 'clock', array( 'size' => 20 ) ) . '<span>' . esc_html( jec_mod( 'hours_display' ) ) . '</span></li>';
	}
	return $rows ? '<ul class="contact-mini">' . implode( '', $rows ) . '</ul>' : '';
}

/**
 * Full postal address as one line.
 */
function jec_full_address() {
	$parts = array( jec_mod( 'street' ), jec_mod( 'locality' ), jec_mod( 'region' ) );
	$addr  = implode( ', ', array_filter( array_map( 'trim', $parts ) ) );
	if ( jec_mod( 'postal' ) ) {
		$addr .= ' ' . jec_mod( 'postal' );
	}
	return preg_replace( '/\s+/', ' ', $addr );
}

/**
 * Contact cards + map.
 *
 * @param array $a Attributes.
 */
function jec_render_contact( $a ) {
	$cards = array();
	if ( jec_mod( 'phone' ) ) {
		$val = '<a href="' . esc_url( jec_tel( jec_mod( 'phone' ) ) ) . '">' . esc_html( jec_mod( 'phone' ) ) . '</a>';
		if ( jec_mod( 'phone_alt' ) ) {
			$val .= '<br><a href="' . esc_url( jec_tel( jec_mod( 'phone_alt' ) ) ) . '">' . esc_html( jec_mod( 'phone_alt' ) ) . '</a>';
		}
		$cards[] = array( 'phone', $a['label_phone'] ?? '', $val );
	}
	if ( jec_mod( 'email' ) ) {
		$cards[] = array( 'mail', $a['label_email'] ?? '', '<a href="mailto:' . esc_attr( antispambot( jec_mod( 'email' ) ) ) . '">' . esc_html( antispambot( jec_mod( 'email' ) ) ) . '</a>' );
	}
	if ( jec_mod( 'street' ) ) {
		$val = esc_html( jec_full_address() );
		if ( jec_mod( 'gbp_url' ) && ! empty( $a['directions'] ) ) {
			$val .= '<br><a class="link-arrow" href="' . esc_url( jec_mod( 'gbp_url' ) ) . '" target="_blank" rel="noopener">' . esc_html( $a['directions'] ) . '</a>';
		}
		$cards[] = array( 'map-pin', $a['label_address'] ?? '', $val );
	}
	if ( jec_mod( 'hours_display' ) ) {
		$cards[] = array( 'clock', $a['label_hours'] ?? '', esc_html( jec_mod( 'hours_display' ) ) );
	}
	if ( ! $cards ) {
		return jec_empty_notice( __( 'Fill in your contact details in Appearance → Customize → Jollity Theme Options.', 'jollity' ) );
	}
	$out  = jec_section_open( 'contact', $a );
	$out .= '<div class="container">' . jec_section_heading( $a ) . '<div class="contact-grid">';
	foreach ( $cards as $card ) {
		$out .= '<div class="contact-card" data-reveal><span class="contact-card__icon">' . jec_icon( $card[0], array( 'size' => 24 ) ) . '</span><h3>' . esc_html( $card[1] ) . '</h3><p>' . $card[2] . '</p></div>';
	}
	$out .= '</div>';
	if ( ! empty( $a['show_map'] ) && jec_mod( 'map_embed' ) ) {
		$out .= sprintf(
			'<div class="map-embed" data-reveal><iframe src="%1$s" title="%2$s" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe></div>',
			esc_url( jec_mod( 'map_embed' ) ),
			/* translators: %s business name */
			esc_attr( sprintf( __( 'Map showing %s', 'jollity' ), jec_business_name() ) )
		);
	}
	return $out . '</div></section>';
}

/**
 * Latest posts.
 *
 * @param array $a Attributes.
 */
function jec_render_posts( $a ) {
	$args = array(
		'post_type'           => 'post',
		'posts_per_page'      => max( 1, (int) ( $a['number'] ?? 3 ) ),
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
	);
	if ( ! empty( $a['category'] ) ) {
		$args['cat'] = (int) $a['category'];
	}
	$posts = get_posts( $args );
	if ( ! $posts ) {
		return jec_empty_notice( __( 'Publish blog posts to show them here.', 'jollity' ) );
	}
	$out  = jec_section_open( 'posts', $a );
	$out .= '<div class="container">' . jec_section_heading( $a ) . '<div class="post-grid">';
	foreach ( $posts as $p ) {
		$out .= jec_post_card( $p );
	}
	$out .= '</div>';
	if ( ! empty( $a['btn_label'] ) ) {
		$out .= '<div class="section-foot">' . jec_button( $a['btn_label'], $a['btn_url'] ?? '', 'primary' ) . '</div>';
	}
	return $out . '</div></section>';
}

/**
 * Business facts drawn from the Customizer.
 */
function jec_business_facts() {
	$facts = array();
	$add   = function ( $label, $value ) use ( &$facts ) {
		if ( '' !== trim( (string) $value ) ) {
			$facts[] = array( 'label' => $label, 'value' => $value );
		}
	};
	$add( __( 'Institute', 'jollity' ), jec_business_name() );
	$add( __( 'Recognition', 'jollity' ), jec_mod( 'affiliation' ) );
	$add( __( 'Established', 'jollity' ), jec_mod( 'founded' ) );
	$add( __( 'Address', 'jollity' ), jec_full_address() );
	$add( __( 'Timings', 'jollity' ), jec_mod( 'hours_display' ) );
	$add( __( 'Phone', 'jollity' ), jec_mod( 'phone' ) );
	if ( jec_mod( 'rating' ) && jec_mod( 'review_count' ) ) {
		/* translators: 1 rating 2 count */
		$add( __( 'Google rating', 'jollity' ), sprintf( __( '%1$s / 5 from %2$s reviews', 'jollity' ), jec_mod( 'rating' ), jec_mod( 'review_count' ) ) );
	}
	$count = jec_course_count();
	if ( $count ) {
		$add( __( 'Courses offered', 'jollity' ), (string) $count );
	}
	$areas = jec_lines( jec_mod( 'area_served' ) );
	if ( $areas ) {
		$add( __( 'Students from', 'jollity' ), implode( ', ', $areas ) );
	}
	return $facts;
}

/**
 * Quick facts.
 *
 * @param array $a Attributes.
 */
function jec_render_facts( $a ) {
	$facts = ! empty( $a['auto'] ) ? jec_business_facts() : array();
	foreach ( (array) ( $a['items'] ?? array() ) as $item ) {
		if ( ! empty( $item['label'] ) && ! empty( $item['value'] ) ) {
			$facts[] = array( 'label' => jec_tokens( $item['label'] ), 'value' => jec_tokens( $item['value'] ) );
		}
	}
	if ( ! $facts ) {
		return jec_empty_notice();
	}
	$out  = jec_section_open( 'facts', $a );
	$out .= '<div class="container facts-wrap">' . jec_section_heading( $a ) . '<dl class="facts-list" data-reveal>';
	foreach ( $facts as $f ) {
		$out .= '<div class="facts-list__row"><dt>' . esc_html( $f['label'] ) . '</dt><dd>' . esc_html( $f['value'] ) . '</dd></div>';
	}
	return $out . '</dl></div></section>';
}

/**
 * Gallery.
 *
 * @param array $a Attributes.
 */
function jec_render_gallery( $a ) {
	$items = array_filter(
		(array) ( $a['items'] ?? array() ),
		fn( $i ) => ! empty( $i['image'] )
	);
	$out  = jec_section_open( 'gallery', $a );
	$out .= '<div class="container">' . jec_section_heading( $a );
	if ( ! $items ) {
		if ( current_user_can( 'edit_posts' ) && ! empty( $a['empty_text'] ) ) {
			$out .= '<div class="jec-empty-notice">' . esc_html( $a['empty_text'] ) . '</div>';
		} elseif ( ! current_user_can( 'edit_posts' ) && ! ( defined( 'REST_REQUEST' ) && REST_REQUEST ) ) {
			return '';
		}
		return $out . '</div></section>';
	}
	$out .= '<div class="gallery-grid" data-lightbox>';
	foreach ( $items as $item ) {
		$id   = (int) ( $item['image']['id'] ?? 0 );
		$full = $id ? wp_get_attachment_image_url( $id, 'large' ) : ( $item['image']['url'] ?? '' );
		$cap  = $item['caption'] ?? '';
		$out .= '<figure class="gallery-item" data-reveal><a href="' . esc_url( $full ) . '" data-caption="' . esc_attr( $cap ) . '">' . jec_media_img( $item['image'], 'jec-card', array( 'alt' => $cap ) ) . '</a>';
		if ( $cap ) {
			$out .= '<figcaption>' . esc_html( $cap ) . '</figcaption>';
		}
		$out .= '</figure>';
	}
	return $out . '</div></div></section>';
}

/**
 * Text section.
 *
 * @param array $a Attributes.
 */
function jec_render_rich( $a ) {
	if ( empty( $a['title'] ) && empty( $a['content'] ) ) {
		return jec_empty_notice();
	}
	$out  = jec_section_open( 'rich', $a );
	$out .= '<div class="container container--narrow">' . jec_section_heading( $a );
	$out .= '<div class="prose" data-reveal>' . jec_paragraphs( $a['content'] ?? '' ) . jec_tick_list( $a['points'] ?? '' ) . '</div>';
	if ( ! empty( $a['btn_label'] ) ) {
		$out .= '<div class="btn-row btn-row--center">' . jec_button( $a['btn_label'], $a['btn_url'] ?? '', 'primary' ) . '</div>';
	}
	return $out . '</div></section>';
}
