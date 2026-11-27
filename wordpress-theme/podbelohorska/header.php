<?php
/**
 * Hlavička webu (stejné značkování jako base.njk webu Eleventy).
 *
 * @package Podbelohorska
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$podbelohorska_tagline = get_bloginfo( 'description' );
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
	<a class="skip-link" href="#obsah"><?php esc_html_e( 'Přeskočit na obsah', 'podbelohorska' ); ?></a>

	<header class="site-header">
		<div class="container header-top">
			<a class="brand" href="<?php echo esc_url( home_url( '/' ) ); ?>">
				<img src="<?php echo esc_url( podbelohorska_logo_url() ); ?>" alt="<?php echo esc_attr( podbelohorska_logo_alt() ); ?>" width="56" height="56">
				<span class="brand-text">
					<strong><?php echo esc_html( get_bloginfo( 'name' ) ); ?></strong>
					<?php if ( $podbelohorska_tagline ) : ?>
						<small><?php echo esc_html( $podbelohorska_tagline ); ?></small>
					<?php endif; ?>
				</span>
			</a>
			<div class="header-contact">
				<?php if ( podbelohorska_mod( 'address_short' ) ) : ?>
					<span><?php echo esc_html( podbelohorska_mod( 'address_short' ) ); ?></span>
				<?php endif; ?>
				<?php if ( podbelohorska_mod( 'phone_office' ) ) : ?>
					<?php podbelohorska_phone_link( podbelohorska_mod( 'phone_office' ) ); ?>
				<?php endif; ?>
				<?php if ( podbelohorska_mod( 'email' ) ) : ?>
					<?php podbelohorska_email_link( podbelohorska_mod( 'email' ) ); ?>
				<?php endif; ?>
			</div>
			<?php if ( podbelohorska_mod( 'edupage_url' ) ) : ?>
				<a class="btn header-btn" href="<?php echo esc_url( podbelohorska_mod( 'edupage_url' ) ); ?>">EduPage</a>
			<?php endif; ?>
			<button class="nav-toggle" type="button" aria-expanded="false" aria-controls="hlavni-menu">
				<span class="nav-toggle-bar"></span>
				<span class="visually-hidden"><?php esc_html_e( 'Menu', 'podbelohorska' ); ?></span>
			</button>
		</div>

		<nav class="main-nav" id="hlavni-menu" aria-label="<?php esc_attr_e( 'Hlavní menu', 'podbelohorska' ); ?>">
			<div class="container nav-inner">
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'primary',
						'container'      => false,
						'menu_class'     => 'menu',
						'items_wrap'     => '<ul class="%2$s">%3$s</ul>',
						'depth'          => 2,
						'walker'         => new Podbelohorska_Walker_Nav_Menu(),
						'fallback_cb'    => 'podbelohorska_fallback_menu',
					)
				);
				?>
			</div>
		</nav>
	</header>

	<main id="obsah">
