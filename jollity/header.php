<?php
/**
 * Site header.
 *
 * @package Jollity
 */

?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link" href="#main"><?php esc_html_e( 'Skip to content', 'jollity' ); ?></a>

<?php if ( jec_mod( 'topbar', true ) ) : ?>
<div class="topbar">
	<div class="container topbar__inner">
		<ul class="topbar__info">
			<?php if ( jec_mod( 'phone' ) ) : ?>
				<li><?php echo jec_icon( 'phone', array( 'size' => 15 ) ); // phpcs:ignore ?><a href="<?php echo esc_url( jec_tel( jec_mod( 'phone' ) ) ); ?>"><?php echo esc_html( jec_mod( 'phone' ) ); ?></a></li>
			<?php endif; ?>
			<?php if ( jec_mod( 'email' ) ) : ?>
				<li class="hide-sm"><?php echo jec_icon( 'mail', array( 'size' => 15 ) ); // phpcs:ignore ?><a href="mailto:<?php echo esc_attr( antispambot( jec_mod( 'email' ) ) ); ?>"><?php echo esc_html( antispambot( jec_mod( 'email' ) ) ); ?></a></li>
			<?php endif; ?>
			<?php if ( jec_mod( 'hours_display' ) ) : ?>
				<li class="hide-md"><?php echo jec_icon( 'clock', array( 'size' => 15 ) ); // phpcs:ignore ?><span><?php echo esc_html( jec_mod( 'hours_display' ) ); ?></span></li>
			<?php endif; ?>
		</ul>
		<?php if ( jec_mod( 'topbar_notice' ) ) : ?>
			<p class="topbar__notice">
				<?php if ( jec_mod( 'topbar_link' ) ) : ?>
					<a href="<?php echo esc_url( jec_mod( 'topbar_link' ) ); ?>"><span class="pulse-dot" aria-hidden="true"></span><?php echo esc_html( jec_tokens( jec_mod( 'topbar_notice' ) ) ); ?></a>
				<?php else : ?>
					<span class="pulse-dot" aria-hidden="true"></span><?php echo esc_html( jec_tokens( jec_mod( 'topbar_notice' ) ) ); ?>
				<?php endif; ?>
			</p>
		<?php endif; ?>
		<div class="topbar__right">
			<?php
			if ( has_nav_menu( 'topbar' ) ) {
				wp_nav_menu(
					array(
						'theme_location' => 'topbar',
						'container'      => false,
						'menu_class'     => 'topbar__menu',
						'depth'          => 1,
						'fallback_cb'    => false,
					)
				);
			}
			jec_social_links( 'social-links--sm' );
			?>
		</div>
	</div>
</div>
<?php endif; ?>

<header class="site-header" data-header>
	<div class="container site-header__inner">
		<?php jec_logo( 'header' ); ?>

		<nav class="primary-nav" id="primary-nav" aria-label="<?php esc_attr_e( 'Main menu', 'jollity' ); ?>" data-nav>
			<div class="primary-nav__head">
				<?php jec_logo( 'drawer' ); ?>
				<button type="button" class="icon-btn" data-nav-close aria-label="<?php esc_attr_e( 'Close menu', 'jollity' ); ?>"><?php echo jec_icon( 'x' ); // phpcs:ignore ?></button>
			</div>
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'container'      => false,
					'menu_class'     => 'menu',
					'menu_id'        => 'primary-menu',
					'depth'          => 3,
					'fallback_cb'    => false,
				)
			);
			?>
			<div class="primary-nav__foot">
				<?php
				if ( jec_mod( 'header_cta' ) && jec_mod( 'header_cta_url' ) ) {
					echo jec_button( jec_mod( 'header_cta' ), jec_mod( 'header_cta_url' ), 'warm' ); // phpcs:ignore
				}
				echo jec_contact_mini(); // phpcs:ignore
				?>
			</div>
		</nav>

		<div class="header-actions">
			<?php if ( jec_mod( 'header_search', true ) ) : ?>
				<button type="button" class="icon-btn" data-search-open aria-expanded="false" aria-controls="search-panel" aria-label="<?php esc_attr_e( 'Search', 'jollity' ); ?>"><?php echo jec_icon( 'search', array( 'size' => 20 ) ); // phpcs:ignore ?></button>
			<?php endif; ?>
			<?php if ( jec_mod( 'header_cta' ) && jec_mod( 'header_cta_url' ) ) : ?>
				<a class="btn btn--primary btn--sm header-cta" href="<?php echo esc_url( jec_mod( 'header_cta_url' ) ); ?>"><span><?php echo esc_html( jec_tokens( jec_mod( 'header_cta' ) ) ); ?></span><?php echo jec_icon( 'arrow-right', array( 'size' => 16 ) ); // phpcs:ignore ?></a>
			<?php endif; ?>
			<button type="button" class="icon-btn nav-toggle" data-nav-open aria-expanded="false" aria-controls="primary-nav" aria-label="<?php esc_attr_e( 'Open menu', 'jollity' ); ?>"><?php echo jec_icon( 'menu' ); // phpcs:ignore ?></button>
		</div>
	</div>

	<?php if ( jec_mod( 'header_search', true ) ) : ?>
	<div class="search-panel" id="search-panel" hidden data-search-panel>
		<div class="container"><?php get_search_form(); ?></div>
	</div>
	<?php endif; ?>
	<div class="nav-overlay" data-nav-overlay hidden></div>
</header>

<main id="main" class="site-main" tabindex="-1">
