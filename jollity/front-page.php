<?php
/**
 * Front page: renders the page chosen in Settings → Reading. All sections are blocks.
 *
 * @package Jollity
 */

if ( 'posts' === get_option( 'show_on_front' ) ) {
	get_template_part( 'index' );
	return;
}

get_header();
while ( have_posts() ) :
	the_post();
	?>
	<div class="entry-content entry-content--blocks">
		<?php the_content(); ?>
	</div>
	<?php
endwhile;
get_footer();
