<?php
/**
 * Pages. Content (including section blocks) is managed in the editor.
 *
 * @package Jollity
 */

get_header();
while ( have_posts() ) :
	the_post();
	if ( ! jec_hide_banner() ) {
		jec_page_banner();
	}
	?>
	<article id="post-<?php the_ID(); ?>" <?php post_class( 'page-article' ); ?>>
		<div class="entry-content entry-content--blocks">
			<?php
			the_content();
			wp_link_pages();
			?>
		</div>
	</article>
	<?php
	if ( comments_open() || get_comments_number() ) {
		echo '<div class="container container--narrow section-pad">';
		comments_template();
		echo '</div>';
	}
endwhile;
get_footer();
