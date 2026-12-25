<?php
/**
 * Template tags used by templates and blocks.
 *
 * @package Jollity
 */

defined( 'ABSPATH' ) || exit;

/**
 * Should the page title banner be hidden on this singular view?
 */
function jec_hide_banner() {
	if ( ! is_singular() ) {
		return false;
	}
	$post = get_post();
	if ( ! $post ) {
		return false;
	}
	if ( is_front_page() || (int) jec_meta( 'hide_banner', $post->ID ) ) {
		return true;
	}
	// Auto-hide when the content begins with a hero block.
	if ( has_blocks( $post ) ) {
		$blocks = parse_blocks( $post->post_content );
		foreach ( $blocks as $block ) {
			if ( empty( $block['blockName'] ) ) {
				continue;
			}
			return 'jec/hero' === $block['blockName'];
		}
	}
	return false;
}

/**
 * Courses listing page (from the Customizer URL).
 *
 * @return array{0:string,1:string}|null [ title, url ]
 */
function jec_courses_page() {
	$url = jec_mod( 'course_base' );
	if ( ! $url ) {
		return null;
	}
	$id = url_to_postid( $url );
	return array( $id ? get_the_title( $id ) : __( 'Courses', 'jollity' ), $url );
}

/**
 * Breadcrumb trail items.
 *
 * @return array[] Each [ name, url ].
 */
function jec_breadcrumb_items() {
	$items = array( array( __( 'Home', 'jollity' ), home_url( '/' ) ) );

	if ( is_front_page() ) {
		return $items;
	}

	$blog_id = (int) get_option( 'page_for_posts' );

	if ( is_singular( 'jec_course' ) ) {
		$base = jec_courses_page();
		if ( $base ) {
			$items[] = $base;
		}
		$terms = get_the_terms( get_the_ID(), 'course_category' );
		if ( $terms && ! is_wp_error( $terms ) ) {
			$items[] = array( $terms[0]->name, get_term_link( $terms[0] ) );
		}
		$items[] = array( get_the_title(), get_permalink() );
	} elseif ( is_singular( 'post' ) ) {
		if ( $blog_id ) {
			$items[] = array( get_the_title( $blog_id ), get_permalink( $blog_id ) );
		}
		$cats = get_the_category();
		if ( $cats ) {
			$items[] = array( $cats[0]->name, get_category_link( $cats[0] ) );
		}
		$items[] = array( get_the_title(), get_permalink() );
	} elseif ( is_page() ) {
		foreach ( array_reverse( get_post_ancestors( get_the_ID() ) ) as $ancestor ) {
			$items[] = array( get_the_title( $ancestor ), get_permalink( $ancestor ) );
		}
		$items[] = array( get_the_title(), get_permalink() );
	} elseif ( is_singular() ) {
		$items[] = array( get_the_title(), get_permalink() );
	} elseif ( is_home() ) {
		if ( $blog_id ) {
			$items[] = array( get_the_title( $blog_id ), get_permalink( $blog_id ) );
		}
	} elseif ( is_tax( 'course_category' ) ) {
		$base = jec_courses_page();
		if ( $base ) {
			$items[] = $base;
		}
		$term    = get_queried_object();
		$items[] = array( $term->name, get_term_link( $term ) );
	} elseif ( is_category() || is_tag() || is_tax() ) {
		if ( $blog_id ) {
			$items[] = array( get_the_title( $blog_id ), get_permalink( $blog_id ) );
		}
		$term    = get_queried_object();
		$items[] = array( $term->name, get_term_link( $term ) );
	} elseif ( is_search() ) {
		/* translators: %s search query */
		$items[] = array( sprintf( __( 'Search: %s', 'jollity' ), get_search_query() ), get_search_link() );
	} elseif ( is_author() ) {
		$items[] = array( get_the_author_meta( 'display_name', get_queried_object_id() ), get_author_posts_url( get_queried_object_id() ) );
	} elseif ( is_archive() ) {
		$items[] = array( wp_strip_all_tags( get_the_archive_title() ), '' );
	} elseif ( is_404() ) {
		$items[] = array( __( 'Page not found', 'jollity' ), '' );
	}
	return $items;
}

/**
 * Render breadcrumbs.
 */
function jec_breadcrumbs() {
	$items = jec_breadcrumb_items();
	if ( count( $items ) < 2 ) {
		return;
	}
	echo '<nav class="breadcrumbs" aria-label="' . esc_attr__( 'Breadcrumb', 'jollity' ) . '"><ol>';
	$last = count( $items ) - 1;
	foreach ( $items as $i => $item ) {
		if ( $i === $last || empty( $item[1] ) ) {
			printf( '<li><span aria-current="page">%s</span></li>', esc_html( $item[0] ) );
		} else {
			printf( '<li><a href="%s">%s</a></li>', esc_url( $item[1] ), esc_html( $item[0] ) );
		}
	}
	echo '</ol></nav>';
}

/**
 * Page title for the banner.
 */
function jec_banner_title() {
	if ( is_singular() ) {
		return get_the_title();
	}
	if ( is_home() ) {
		$blog = (int) get_option( 'page_for_posts' );
		return $blog ? get_the_title( $blog ) : get_bloginfo( 'name' );
	}
	if ( is_search() ) {
		/* translators: %s: search query */
		return sprintf( __( 'Results for “%s”', 'jollity' ), get_search_query() );
	}
	if ( is_404() ) {
		return __( 'Page not found', 'jollity' );
	}
	if ( is_archive() ) {
		return wp_strip_all_tags( get_the_archive_title() );
	}
	return get_bloginfo( 'name' );
}

/**
 * Banner subtitle.
 */
function jec_banner_subtitle() {
	if ( is_singular() ) {
		$post = get_post();
		return has_excerpt( $post ) ? jec_tokens( $post->post_excerpt ) : '';
	}
	if ( is_home() ) {
		$blog = (int) get_option( 'page_for_posts' );
		return $blog && has_excerpt( $blog ) ? get_the_excerpt( $blog ) : '';
	}
	if ( is_archive() ) {
		return wp_strip_all_tags( get_the_archive_description() );
	}
	return '';
}

/**
 * Render the page banner (title + breadcrumbs).
 *
 * @param array $args Optional: meta (HTML string) chips under the title.
 */
function jec_page_banner( $args = array() ) {
	$subtitle = $args['subtitle'] ?? jec_banner_subtitle();
	?>
	<header class="page-banner">
		<div class="page-banner__bg" aria-hidden="true"><span class="orb orb--1"></span><span class="orb orb--2"></span><span class="grid-lines"></span></div>
		<div class="container page-banner__inner">
			<?php jec_breadcrumbs(); ?>
			<h1 class="page-banner__title entry-title"><?php echo esc_html( $args['title'] ?? jec_banner_title() ); ?></h1>
			<?php if ( $subtitle ) : ?>
				<p class="page-banner__subtitle"><?php echo esc_html( $subtitle ); ?></p>
			<?php endif; ?>
			<?php
			if ( ! empty( $args['meta'] ) ) {
				echo $args['meta']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Built from escaped parts.
			}
			?>
		</div>
	</header>
	<?php
}

/**
 * Site logo markup.
 *
 * @param string $context header|footer.
 */
function jec_logo( $context = 'header' ) {
	$name = get_bloginfo( 'name' );
	$img  = '';
	if ( 'footer' === $context && jec_mod( 'footer_logo' ) ) {
		$img = wp_get_attachment_image( (int) jec_mod( 'footer_logo' ), 'medium', false, array( 'alt' => $name, 'class' => 'site-logo__img', 'loading' => 'lazy' ) );
	} elseif ( has_custom_logo() ) {
		$img = wp_get_attachment_image(
			(int) get_theme_mod( 'custom_logo' ),
			'medium',
			false,
			array(
				'alt'           => $name,
				'class'         => 'site-logo__img',
				'fetchpriority' => 'high',
				'loading'       => 'eager',
			)
		);
	}
	$tag = ( 'header' === $context && is_front_page() ) ? 'p' : 'div';
	printf(
		'<%1$s class="site-logo site-logo--%2$s"><a href="%3$s" rel="home" aria-label="%4$s">%5$s</a></%1$s>',
		tag_escape( $tag ),
		esc_attr( $context ),
		esc_url( home_url( '/' ) ),
		/* translators: %s site name */
		esc_attr( sprintf( __( '%s — home', 'jollity' ), $name ) ),
		$img ? $img : '<span class="site-logo__text">' . esc_html( $name ) . '</span>' // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	);
}

/**
 * Social profile URLs keyed by icon.
 */
function jec_social_profiles() {
	$map = array(
		'facebook'  => 'social_facebook',
		'instagram' => 'social_instagram',
		'youtube'   => 'social_youtube',
		'linkedin'  => 'social_linkedin',
		'x-social'  => 'social_x',
		'google'    => 'gbp_url',
	);
	$out = array();
	foreach ( $map as $icon => $key ) {
		$url = jec_mod( $key );
		if ( $url ) {
			$out[ $icon ] = $url;
		}
	}
	return $out;
}

/**
 * Render social links.
 *
 * @param string $class Extra class.
 */
function jec_social_links( $class = '' ) {
	$profiles = jec_social_profiles();
	if ( ! $profiles ) {
		return;
	}
	$labels = array(
		'facebook'  => 'Facebook',
		'instagram' => 'Instagram',
		'youtube'   => 'YouTube',
		'linkedin'  => 'LinkedIn',
		'x-social'  => 'X',
		'google'    => __( 'Google Business Profile', 'jollity' ),
	);
	echo '<ul class="social-links ' . esc_attr( $class ) . '">';
	foreach ( $profiles as $icon => $url ) {
		printf(
			'<li><a href="%s" target="_blank" rel="noopener me" aria-label="%s">%s</a></li>',
			esc_url( $url ),
			esc_attr( $labels[ $icon ] ),
			jec_icon( $icon, array( 'size' => 18 ) ) // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		);
	}
	echo '</ul>';
}

/**
 * Star rating markup.
 *
 * @param float $rating Rating.
 */
function jec_stars( $rating ) {
	$rating = max( 0, min( 5, (float) $rating ) );
	$pct    = $rating / 5 * 100;
	/* translators: %s rating */
	$label = sprintf( __( 'Rated %s out of 5', 'jollity' ), $rating );
	return sprintf(
		'<span class="stars" role="img" aria-label="%1$s"><span class="stars__fill" style="width:%2$s%%"></span></span>',
		esc_attr( $label ),
		esc_attr( round( $pct, 1 ) )
	);
}

/**
 * Course icon name.
 *
 * @param int $post_id Post.
 */
function jec_course_icon( $post_id ) {
	$icon = jec_meta( 'icon', $post_id );
	if ( ! $icon ) {
		$terms = get_the_terms( $post_id, 'course_category' );
		if ( $terms && ! is_wp_error( $terms ) ) {
			$icon = get_term_meta( $terms[0]->term_id, 'jec_icon', true );
		}
	}
	return $icon ? $icon : 'book-open';
}

/**
 * Course card markup.
 *
 * @param WP_Post|int $post Post.
 */
function jec_course_card( $post ) {
	$post  = get_post( $post );
	$terms = get_the_terms( $post, 'course_category' );
	$slugs = ( $terms && ! is_wp_error( $terms ) ) ? wp_list_pluck( $terms, 'slug' ) : array();
	$cat   = ( $terms && ! is_wp_error( $terms ) ) ? $terms[0]->name : '';
	$badge = jec_meta( 'badge', $post->ID );
	$dur   = jec_meta( 'duration', $post->ID );
	$level = jec_meta( 'level', $post->ID );
	$cta   = jec_mod( 'course_card_cta', __( 'View course', 'jollity' ) );
	ob_start();
	?>
	<article class="course-card" data-cats="<?php echo esc_attr( implode( ' ', $slugs ) ); ?>">
		<a class="course-card__media" href="<?php echo esc_url( get_permalink( $post ) ); ?>" tabindex="-1" aria-hidden="true">
			<?php if ( has_post_thumbnail( $post ) ) : ?>
				<?php echo get_the_post_thumbnail( $post, 'jec-card', array( 'loading' => 'lazy', 'alt' => '' ) ); ?>
			<?php else : ?>
				<span class="course-card__art"><span class="course-card__art-icon"><?php echo jec_icon( jec_course_icon( $post->ID ), array( 'size' => 44 ) ); // phpcs:ignore ?></span></span>
			<?php endif; ?>
			<?php if ( $badge ) : ?>
				<span class="badge badge--warm course-card__badge"><?php echo esc_html( $badge ); ?></span>
			<?php endif; ?>
		</a>
		<div class="course-card__body">
			<?php if ( $cat ) : ?>
				<span class="course-card__cat"><?php echo esc_html( $cat ); ?></span>
			<?php endif; ?>
			<h3 class="course-card__title"><a href="<?php echo esc_url( get_permalink( $post ) ); ?>"><?php echo esc_html( get_the_title( $post ) ); ?></a></h3>
			<p class="course-card__excerpt"><?php echo esc_html( jec_plain_excerpt( $post, 110 ) ); ?></p>
			<ul class="course-card__meta">
				<?php if ( $dur ) : ?>
					<li><?php echo jec_icon( 'clock', array( 'size' => 16 ) ); // phpcs:ignore ?><span><?php echo esc_html( $dur ); ?></span></li>
				<?php endif; ?>
				<?php if ( $level ) : ?>
					<li><?php echo jec_icon( 'layers', array( 'size' => 16 ) ); // phpcs:ignore ?><span><?php echo esc_html( $level ); ?></span></li>
				<?php endif; ?>
			</ul>
		</div>
		<a class="course-card__cta" href="<?php echo esc_url( get_permalink( $post ) ); ?>" aria-label="<?php echo esc_attr( $cta . ': ' . get_the_title( $post ) ); ?>">
			<span><?php echo esc_html( $cta ); ?></span><?php echo jec_icon( 'arrow-right', array( 'size' => 18 ) ); // phpcs:ignore ?>
		</a>
	</article>
	<?php
	return ob_get_clean();
}

/**
 * Blog post card.
 *
 * @param WP_Post|int $post Post.
 */
function jec_post_card( $post ) {
	$post = get_post( $post );
	$cats = get_the_category( $post->ID );
	ob_start();
	?>
	<article class="post-card">
		<a class="post-card__media" href="<?php echo esc_url( get_permalink( $post ) ); ?>" tabindex="-1" aria-hidden="true">
			<?php if ( has_post_thumbnail( $post ) ) : ?>
				<?php echo get_the_post_thumbnail( $post, 'jec-card', array( 'loading' => 'lazy', 'alt' => '' ) ); ?>
			<?php else : ?>
				<span class="post-card__art"><?php echo jec_icon( 'book-open', array( 'size' => 40 ) ); // phpcs:ignore ?></span>
			<?php endif; ?>
		</a>
		<div class="post-card__body">
			<div class="post-card__meta">
				<?php if ( $cats ) : ?>
					<span class="badge"><?php echo esc_html( $cats[0]->name ); ?></span>
				<?php endif; ?>
				<time datetime="<?php echo esc_attr( get_the_date( 'c', $post ) ); ?>"><?php echo esc_html( get_the_date( '', $post ) ); ?></time>
			</div>
			<h3 class="post-card__title"><a href="<?php echo esc_url( get_permalink( $post ) ); ?>"><?php echo esc_html( get_the_title( $post ) ); ?></a></h3>
			<p class="post-card__excerpt"><?php echo esc_html( jec_plain_excerpt( $post, 130 ) ); ?></p>
		</div>
	</article>
	<?php
	return ob_get_clean();
}

/**
 * Render FAQ accordion items.
 *
 * @param WP_Post[] $faqs FAQs.
 * @param bool      $open_first Open first item.
 */
function jec_faq_list( $faqs, $open_first = true ) {
	if ( ! $faqs ) {
		return '';
	}
	$out = '<div class="faq-list">';
	foreach ( $faqs as $i => $faq ) {
		$out .= sprintf(
			'<details class="faq-item"%1$s><summary><span class="faq-item__q">%2$s</span><span class="faq-item__icon" aria-hidden="true"></span></summary><div class="faq-item__a">%3$s</div></details>',
			( $open_first && 0 === $i ) ? ' open' : '',
			esc_html( jec_tokens( get_the_title( $faq ) ) ),
			wp_kses_post( wpautop( jec_tokens( $faq->post_content ) ) )
		);
	}
	return $out . '</div>';
}

/**
 * Comments callback-free template helper: post meta line.
 */
function jec_post_meta() {
	$author = get_the_author();
	printf(
		'<div class="entry-meta">%1$s<span>%2$s <time datetime="%3$s">%4$s</time></span></div>',
		$author ? '<span>' . jec_icon( 'user', array( 'size' => 16 ) ) . ' ' . esc_html( $author ) . '</span>' : '', // phpcs:ignore
		jec_icon( 'calendar', array( 'size' => 16 ) ), // phpcs:ignore
		esc_attr( get_the_modified_date( 'c' ) ),
		/* translators: %s date */
		esc_html( sprintf( __( 'Updated %s', 'jollity' ), get_the_modified_date() ) )
	);
}

add_filter( 'walker_nav_menu_start_el', 'jec_submenu_toggle', 10, 4 );
/**
 * Add an accessible submenu toggle button to parent items in the primary menu.
 *
 * @param string   $output Item output.
 * @param WP_Post  $item   Item.
 * @param int      $depth  Depth.
 * @param stdClass $args   Args.
 */
function jec_submenu_toggle( $output, $item, $depth, $args ) {
	if ( isset( $args->theme_location ) && 'primary' === $args->theme_location && in_array( 'menu-item-has-children', (array) $item->classes, true ) ) {
		/* translators: %s menu item title */
		$label   = sprintf( __( 'Show submenu for %s', 'jollity' ), wp_strip_all_tags( $item->title ) );
		$output .= '<button type="button" class="submenu-toggle" aria-expanded="false" aria-label="' . esc_attr( $label ) . '">' . jec_icon( 'chevron-down', array( 'size' => 16 ) ) . '</button>';
	}
	return $output;
}

/**
 * Numbered pagination.
 */
function jec_pagination() {
	the_posts_pagination(
		array(
			'mid_size'  => 1,
			'prev_text' => jec_icon( 'chevron-left', array( 'size' => 18 ) ) . '<span class="screen-reader-text">' . __( 'Previous', 'jollity' ) . '</span>',
			'next_text' => '<span class="screen-reader-text">' . __( 'Next', 'jollity' ) . '</span>' . jec_icon( 'chevron-right', array( 'size' => 18 ) ),
		)
	);
}
