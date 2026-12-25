<?php
/**
 * 404.
 *
 * @package Jollity
 */

get_header();
jec_page_banner();
?>
<div class="container container--narrow section-pad empty-state">
	<p class="big-404" aria-hidden="true">404</p>
	<p><?php esc_html_e( 'The page you are looking for has moved or no longer exists. Try a search or head back to the home page.', 'jollity' ); ?></p>
	<?php get_search_form(); ?>
	<div class="btn-row btn-row--center"><?php echo jec_button( __( 'Go to home page', 'jollity' ), home_url( '/' ), 'primary' ); // phpcs:ignore ?></div>
</div>
<?php
get_footer();
