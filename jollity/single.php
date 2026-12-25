<?php
/**
 * Single blog post.
 *
 * @package Jollity
 */

get_header();
while ( have_posts() ) :
	the_post();
	ob_start();
	jec_post_meta();
	jec_page_banner( array( 'meta' => ob_get_clean() ) );
	?>
	<div class="container section-pad layout-sidebar<?php echo is_active_sidebar( 'sidebar-blog' ) ? '' : ' layout-sidebar--none'; ?>">
		<article id="post-<?php the_ID(); ?>" <?php post_class( 'layout-sidebar__main single-article' ); ?>>
			<?php if ( has_post_thumbnail() ) : ?>
				<figure class="single-article__media"><?php the_post_thumbnail( 'jec-wide', array( 'fetchpriority' => 'high', 'loading' => 'eager' ) ); ?></figure>
			<?php endif; ?>
			<div class="entry-content entry-content--article prose">
				<?php
				the_content();
				wp_link_pages();
				?>
			</div>
			<?php
			$jec_tags = get_the_tag_list( '<div class="tag-list">', '', '</div>' );
			if ( $jec_tags ) {
				echo wp_kses_post( $jec_tags );
			}
			the_post_navigation(
				array(
					'prev_text' => '<small>' . esc_html__( 'Previous', 'jollity' ) . '</small><span>%title</span>',
					'next_text' => '<small>' . esc_html__( 'Next', 'jollity' ) . '</small><span>%title</span>',
				)
			);
			if ( comments_open() || get_comments_number() ) {
				comments_template();
			}
			?>
		</article>
		<?php if ( is_active_sidebar( 'sidebar-blog' ) ) : ?>
			<aside class="layout-sidebar__aside widget-area" aria-label="<?php esc_attr_e( 'Sidebar', 'jollity' ); ?>"><?php dynamic_sidebar( 'sidebar-blog' ); ?></aside>
		<?php endif; ?>
	</div>
	<?php
endwhile;
get_footer();
