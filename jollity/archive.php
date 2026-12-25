<?php
/**
 * Archives (categories, tags, authors, dates).
 *
 * @package Jollity
 */

get_header();
jec_page_banner();
?>
<div class="container section-pad layout-sidebar<?php echo is_active_sidebar( 'sidebar-blog' ) ? '' : ' layout-sidebar--none'; ?>">
	<div class="layout-sidebar__main">
		<?php if ( have_posts() ) : ?>
			<div class="post-grid post-grid--2">
				<?php
				while ( have_posts() ) :
					the_post();
					echo 'jec_course' === get_post_type() ? jec_course_card( get_post() ) : jec_post_card( get_post() ); // phpcs:ignore
				endwhile;
				?>
			</div>
			<?php jec_pagination(); ?>
		<?php else : ?>
			<div class="empty-state">
				<p><?php esc_html_e( 'Nothing found here yet.', 'jollity' ); ?></p>
				<?php get_search_form(); ?>
			</div>
		<?php endif; ?>
	</div>
	<?php if ( is_active_sidebar( 'sidebar-blog' ) ) : ?>
		<aside class="layout-sidebar__aside widget-area" aria-label="<?php esc_attr_e( 'Sidebar', 'jollity' ); ?>"><?php dynamic_sidebar( 'sidebar-blog' ); ?></aside>
	<?php endif; ?>
</div>
<?php
get_footer();
