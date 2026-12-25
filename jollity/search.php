<?php
/**
 * Search results (courses and articles).
 *
 * @package Jollity
 */

get_header();
jec_page_banner();
?>
<div class="container section-pad">
	<div class="search-again"><?php get_search_form(); ?></div>
	<?php if ( have_posts() ) : ?>
		<div class="course-grid">
			<?php
			while ( have_posts() ) :
				the_post();
				echo 'jec_course' === get_post_type() ? jec_course_card( get_post() ) : jec_post_card( get_post() ); // phpcs:ignore
			endwhile;
			?>
		</div>
		<?php jec_pagination(); ?>
	<?php else : ?>
		<div class="empty-state"><p><?php esc_html_e( 'No results matched your search. Try another word, or call us and we will guide you.', 'jollity' ); ?></p></div>
	<?php endif; ?>
</div>
<?php
get_footer();
