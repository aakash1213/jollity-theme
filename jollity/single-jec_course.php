<?php
/**
 * Single course.
 *
 * @package Jollity
 */

get_header();
while ( have_posts() ) :
	the_post();
	$jec_id     = get_the_ID();
	$jec_chips  = array(
		'clock'       => jec_meta( 'duration' ),
		'layers'      => jec_meta( 'level' ),
		'users'       => jec_meta( 'mode' ),
		'certificate' => jec_meta( 'certificate' ),
	);
	$jec_meta_html = '<ul class="banner-chips">';
	foreach ( array_filter( $jec_chips ) as $jec_icon => $jec_val ) {
		$jec_meta_html .= '<li>' . jec_icon( $jec_icon, array( 'size' => 16 ) ) . '<span>' . esc_html( $jec_val ) . '</span></li>';
	}
	$jec_meta_html .= '</ul>';
	jec_page_banner( array( 'meta' => $jec_meta_html ) );

	$jec_facts = array(
		__( 'Duration', 'jollity' )         => jec_meta( 'duration' ),
		__( 'Level', 'jollity' )            => jec_meta( 'level' ),
		__( 'Mode', 'jollity' )             => jec_meta( 'mode' ),
		__( 'Batch timings', 'jollity' )    => jec_meta( 'schedule' ),
		__( 'Eligibility', 'jollity' )      => jec_meta( 'eligibility' ),
		__( 'Certificate', 'jollity' )      => jec_meta( 'certificate' ),
		__( 'Language', 'jollity' )         => jec_meta( 'language' ),
		__( 'Course code', 'jollity' )      => jec_meta( 'code' ),
	);
	$jec_highlights = jec_lines( jec_meta( 'highlights' ) );
	$jec_syllabus   = jec_lines( jec_meta( 'syllabus' ) );
	$jec_careers    = jec_lines( jec_meta( 'careers' ) );
	$jec_faqs       = jec_get_faqs( (int) jec_meta( 'faq_group' ) );
	?>
	<div class="container section-pad course-layout">
		<article id="post-<?php the_ID(); ?>" <?php post_class( 'course-main' ); ?>>
			<?php if ( has_post_thumbnail() ) : ?>
				<figure class="course-main__media"><?php the_post_thumbnail( 'jec-wide', array( 'fetchpriority' => 'high', 'loading' => 'eager' ) ); ?></figure>
			<?php endif; ?>

			<div class="entry-content entry-content--article prose"><?php the_content(); ?></div>

			<?php if ( $jec_highlights ) : ?>
				<section class="course-block">
					<h2><?php echo esc_html( jec_mod( 'course_highlights_title', __( 'Course highlights', 'jollity' ) ) ); ?></h2>
					<ul class="highlight-grid">
						<?php foreach ( $jec_highlights as $jec_h ) : ?>
							<li><?php echo jec_icon( 'check-circle', array( 'size' => 22 ) ); // phpcs:ignore ?><span><?php echo jec_inline( $jec_h ); // phpcs:ignore ?></span></li>
						<?php endforeach; ?>
					</ul>
				</section>
			<?php endif; ?>

			<?php if ( $jec_syllabus ) : ?>
				<section class="course-block">
					<h2><?php echo esc_html( jec_mod( 'course_syllabus_title', __( 'What you will learn', 'jollity' ) ) ); ?></h2>
					<ol class="syllabus-list">
						<?php foreach ( $jec_syllabus as $jec_i => $jec_s ) : ?>
							<li><span class="syllabus-list__num"><?php echo esc_html( sprintf( '%02d', $jec_i + 1 ) ); ?></span><span><?php echo jec_inline( $jec_s ); // phpcs:ignore ?></span></li>
						<?php endforeach; ?>
					</ol>
				</section>
			<?php endif; ?>

			<?php if ( $jec_careers ) : ?>
				<section class="course-block">
					<h2><?php echo esc_html( jec_mod( 'course_careers_title', __( 'Career options', 'jollity' ) ) ); ?></h2>
					<ul class="chip-list">
						<?php foreach ( $jec_careers as $jec_c ) : ?>
							<li><?php echo jec_icon( 'briefcase', array( 'size' => 16 ) ); // phpcs:ignore ?><?php echo esc_html( $jec_c ); ?></li>
						<?php endforeach; ?>
					</ul>
				</section>
			<?php endif; ?>

			<?php if ( $jec_faqs ) : ?>
				<section class="course-block">
					<h2><?php echo esc_html( jec_mod( 'course_faq_title', __( 'Frequently asked questions', 'jollity' ) ) ); ?></h2>
					<?php echo jec_faq_list( $jec_faqs ); // phpcs:ignore ?>
				</section>
			<?php endif; ?>
		</article>

		<aside class="course-aside" aria-label="<?php esc_attr_e( 'Course summary and enquiry', 'jollity' ); ?>">
			<div class="course-aside__card">
				<span class="course-aside__icon"><?php echo jec_icon( jec_course_icon( $jec_id ), array( 'size' => 30 ) ); // phpcs:ignore ?></span>
				<dl class="info-list">
					<?php foreach ( array_filter( $jec_facts ) as $jec_label => $jec_val ) : ?>
						<div><dt><?php echo esc_html( $jec_label ); ?></dt><dd><?php echo esc_html( $jec_val ); ?></dd></div>
					<?php endforeach; ?>
				</dl>
				<div class="btn-stack">
					<?php
					if ( jec_mod( 'phone' ) ) {
						echo jec_button( jec_mod( 'label_call', __( 'Call', 'jollity' ) ) . ' ' . jec_mod( 'phone' ), jec_tel( jec_mod( 'phone' ) ), 'primary', 'phone' ); // phpcs:ignore
					}
					if ( jec_whatsapp_url() ) {
						/* translators: %s course */
						echo jec_button( jec_mod( 'label_whatsapp', 'WhatsApp' ), jec_whatsapp_url( sprintf( __( 'Hello, I want details about the %s course.', 'jollity' ), get_the_title() ) ), 'ghost', 'whatsapp' ); // phpcs:ignore
					}
					?>
				</div>
			</div>
			<div class="course-aside__card course-aside__card--form" id="enquiry">
				<?php if ( jec_mod( 'course_cta_title' ) ) : ?>
					<h2 class="course-aside__title"><?php echo esc_html( jec_tokens( jec_mod( 'course_cta_title' ) ) ); ?></h2>
				<?php endif; ?>
				<?php if ( jec_mod( 'course_cta_text' ) ) : ?>
					<p><?php echo esc_html( jec_tokens( jec_mod( 'course_cta_text' ) ) ); ?></p>
				<?php endif; ?>
				<?php echo jec_inquiry_form( array( 'button_label' => jec_mod( 'course_cta_label' ) ) ); // phpcs:ignore ?>
			</div>
			<?php if ( is_active_sidebar( 'sidebar-course' ) ) : ?>
				<div class="widget-area"><?php dynamic_sidebar( 'sidebar-course' ); ?></div>
			<?php endif; ?>
		</aside>
	</div>

	<?php
	$jec_terms   = wp_get_post_terms( $jec_id, 'course_category', array( 'fields' => 'ids' ) );
	$jec_related = get_posts(
		array(
			'post_type'      => 'jec_course',
			'posts_per_page' => 3,
			'post__not_in'   => array( $jec_id ),
			'tax_query'      => $jec_terms ? array( array( 'taxonomy' => 'course_category', 'terms' => $jec_terms ) ) : array(), // phpcs:ignore
			'orderby'        => 'menu_order',
			'order'          => 'ASC',
		)
	);
	// Top up from other categories so the row is always full.
	if ( count( $jec_related ) < 3 ) {
		$jec_related = array_merge(
			$jec_related,
			get_posts(
				array(
					'post_type'      => 'jec_course',
					'posts_per_page' => 3 - count( $jec_related ),
					'post__not_in'   => array_merge( array( $jec_id ), wp_list_pluck( $jec_related, 'ID' ) ),
					'meta_key'       => '_jec_featured', // phpcs:ignore
					'orderby'        => array( 'meta_value_num' => 'DESC', 'menu_order' => 'ASC' ),
				)
			)
		);
	}
	if ( $jec_related ) :
		?>
		<section class="jec-section bg-soft">
			<div class="container">
				<header class="section-head section-head--left"><h2 class="section-title"><?php echo esc_html( jec_mod( 'course_related_title', __( 'Related courses', 'jollity' ) ) ); ?></h2></header>
				<div class="course-grid">
					<?php
					foreach ( $jec_related as $jec_r ) {
						echo jec_course_card( $jec_r ); // phpcs:ignore
					}
					?>
				</div>
			</div>
		</section>
		<?php
	endif;
endwhile;
get_footer();
