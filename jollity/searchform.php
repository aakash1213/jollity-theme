<?php
/**
 * Search form.
 *
 * @package Jollity
 */

$jec_id = wp_unique_id( 'search-' );
?>
<form role="search" method="get" class="search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label class="screen-reader-text" for="<?php echo esc_attr( $jec_id ); ?>"><?php esc_html_e( 'Search for:', 'jollity' ); ?></label>
	<?php echo jec_icon( 'search', array( 'size' => 20 ) ); // phpcs:ignore ?>
	<input type="search" id="<?php echo esc_attr( $jec_id ); ?>" class="search-form__input" placeholder="<?php esc_attr_e( 'Search courses, topics…', 'jollity' ); ?>" value="<?php echo get_search_query(); ?>" name="s">
	<button type="submit" class="btn btn--primary btn--sm"><span><?php esc_html_e( 'Search', 'jollity' ); ?></span></button>
</form>
