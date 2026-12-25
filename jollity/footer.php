<?php
/**
 * Site footer.
 *
 * @package Jollity
 */

$jec_about = jec_mod( 'footer_about', jec_mod( 'biz_description' ) );
?>
</main>

<footer class="site-footer">
	<div class="site-footer__glow" aria-hidden="true"></div>
	<?php if ( jec_mod( 'footer_cta_title' ) ) : ?>
		<div class="container">
			<div class="footer-cta">
				<div>
					<p class="footer-cta__title"><?php echo jec_format_title( jec_mod( 'footer_cta_title' ) ); // phpcs:ignore ?></p>
					<?php if ( jec_mod( 'footer_cta_text' ) ) : ?>
						<p class="footer-cta__text"><?php echo esc_html( jec_tokens( jec_mod( 'footer_cta_text' ) ) ); ?></p>
					<?php endif; ?>
				</div>
				<div class="btn-row">
					<?php
					echo jec_button( jec_mod( 'footer_cta_label' ), jec_mod( 'footer_cta_url' ), 'warm' ); // phpcs:ignore
					if ( jec_whatsapp_url() ) {
						echo jec_button( jec_mod( 'label_whatsapp', 'WhatsApp' ), jec_whatsapp_url(), 'light', 'whatsapp' ); // phpcs:ignore
					}
					?>
				</div>
			</div>
		</div>
	<?php endif; ?>

	<div class="container footer-grid">
		<div class="footer-col footer-col--brand">
			<?php jec_logo( 'footer' ); ?>
			<?php if ( $jec_about ) : ?>
				<p class="footer-about"><?php echo esc_html( jec_tokens( $jec_about ) ); ?></p>
			<?php endif; ?>
			<?php if ( jec_mod( 'affiliation' ) ) : ?>
				<p class="footer-badge"><?php echo jec_icon( 'award', array( 'size' => 18 ) ); // phpcs:ignore ?><span><?php echo esc_html( jec_mod( 'affiliation' ) ); ?></span></p>
			<?php endif; ?>
			<?php jec_social_links(); ?>
		</div>

		<?php foreach ( array( 'footer_1', 'footer_2' ) as $jec_loc ) : ?>
			<?php if ( has_nav_menu( $jec_loc ) ) : ?>
				<div class="footer-col">
					<h2 class="footer-title"><?php echo esc_html( wp_get_nav_menu_name( $jec_loc ) ); ?></h2>
					<?php
					wp_nav_menu(
						array(
							'theme_location' => $jec_loc,
							'container'      => false,
							'menu_class'     => 'footer-menu',
							'depth'          => 1,
						)
					);
					?>
				</div>
			<?php endif; ?>
		<?php endforeach; ?>

		<div class="footer-col">
			<?php if ( jec_mod( 'footer_contact_title' ) ) : ?>
				<h2 class="footer-title"><?php echo esc_html( jec_mod( 'footer_contact_title' ) ); ?></h2>
			<?php endif; ?>
			<?php echo jec_contact_mini(); // phpcs:ignore ?>
		</div>

		<?php if ( is_active_sidebar( 'footer-extra' ) ) : ?>
			<div class="footer-col"><?php dynamic_sidebar( 'footer-extra' ); ?></div>
		<?php endif; ?>
	</div>

	<div class="footer-bottom">
		<div class="container footer-bottom__inner">
			<p><?php echo esc_html( jec_tokens( jec_mod( 'copyright', '© {year} {site}' ) ) ); ?></p>
			<?php
			if ( has_nav_menu( 'legal' ) ) {
				wp_nav_menu(
					array(
						'theme_location' => 'legal',
						'container'      => false,
						'menu_class'     => 'legal-menu',
						'depth'          => 1,
					)
				);
			}
			?>
		</div>
	</div>
</footer>

<?php if ( jec_mod( 'whatsapp_float', true ) && jec_whatsapp_url() ) : ?>
	<a class="wa-float" href="<?php echo esc_url( jec_whatsapp_url() ); ?>" target="_blank" rel="noopener" aria-label="<?php echo esc_attr( jec_mod( 'label_whatsapp', 'WhatsApp' ) ); ?>"><?php echo jec_icon( 'whatsapp', array( 'size' => 28 ) ); // phpcs:ignore ?></a>
<?php endif; ?>

<button type="button" class="to-top" data-to-top aria-label="<?php esc_attr_e( 'Back to top', 'jollity' ); ?>" hidden><?php echo jec_icon( 'chevron-down', array( 'size' => 20 ) ); // phpcs:ignore ?></button>

<?php if ( jec_mod( 'mobile_bar', true ) ) : ?>
	<nav class="mobile-bar" aria-label="<?php esc_attr_e( 'Quick contact', 'jollity' ); ?>">
		<?php if ( jec_mod( 'phone' ) ) : ?>
			<a href="<?php echo esc_url( jec_tel( jec_mod( 'phone' ) ) ); ?>"><?php echo jec_icon( 'phone', array( 'size' => 20 ) ); // phpcs:ignore ?><span><?php echo esc_html( jec_mod( 'label_call', __( 'Call', 'jollity' ) ) ); ?></span></a>
		<?php endif; ?>
		<?php if ( jec_whatsapp_url() ) : ?>
			<a href="<?php echo esc_url( jec_whatsapp_url() ); ?>" target="_blank" rel="noopener"><?php echo jec_icon( 'whatsapp', array( 'size' => 20 ) ); // phpcs:ignore ?><span><?php echo esc_html( jec_mod( 'label_whatsapp', 'WhatsApp' ) ); ?></span></a>
		<?php endif; ?>
		<?php if ( jec_mod( 'enquire_url' ) ) : ?>
			<a class="is-primary" href="<?php echo esc_url( jec_mod( 'enquire_url' ) ); ?>"><?php echo jec_icon( 'mail', array( 'size' => 20 ) ); // phpcs:ignore ?><span><?php echo esc_html( jec_mod( 'label_enquire', __( 'Enquire', 'jollity' ) ) ); ?></span></a>
		<?php endif; ?>
	</nav>
<?php endif; ?>

<?php wp_footer(); ?>
</body>
</html>
