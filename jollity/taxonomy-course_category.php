<?php
/**
 * Course category archive.
 *
 * @package Jollity
 */

get_header();
jec_page_banner();
$jec_term = get_queried_object();
$jec_faqs = jec_get_faqs( (int) get_term_meta( $jec_term->term_id, 'jec_faq_group', true ) );
?>
<div class="container section-pad">
	<?php if ( have_posts() ) : ?>
		<div class="course-grid">
			<?php
			while ( have_posts() ) :
				the_post();
				echo jec_course_card( get_post() ); // phpcs:ignore
			endwhile;
			?>
		</div>
		<?php jec_pagination(); ?>
	<?php else : ?>
		<div class="empty-state"><p><?php esc_html_e( 'No courses in this category yet.', 'jollity' ); ?></p></div>
	<?php endif; ?>
</div>
<?php if ( $jec_faqs ) : ?>
	<section class="jec-section bg-soft jec-faq is-stack">
		<div class="container faq-wrap">
			<header class="section-head section-head--center">
				<h2 class="section-title">
					<?php
					/* translators: %s category */
					echo esc_html( sprintf( __( '%s — FAQs', 'jollity' ), $jec_term->name ) );
					?>
				</h2>
			</header>
			<div class="faq-wrap__list"><?php echo jec_faq_list( $jec_faqs ); // phpcs:ignore ?></div>
		</div>
	</section>
<?php endif; ?>
<?php
get_footer();
