<?php
/**
 * Stránka nenalezena – jako 404.njk webu Eleventy.
 *
 * @package Podbelohorska
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

podbelohorska_page_head(
	__( 'Stránka nenalezena', 'podbelohorska' ),
	__( 'Požadovaná stránka neexistuje nebo byla přesunuta.', 'podbelohorska' ),
	'',
	array(
		podbelohorska_home_crumb(),
		array(
			'label' => __( 'Stránka nenalezena', 'podbelohorska' ),
			'url'   => '',
		),
	)
);
?>
	<div class="container page-layout no-sidebar">
		<div class="prose">
			<p><?php esc_html_e( 'Adresu se nepodařilo najít. Možná obsahuje překlep, nebo byla stránka mezitím přesunuta či odstraněna.', 'podbelohorska' ); ?></p>
			<p><?php esc_html_e( 'Pokračujte prosím na některou z těchto stránek:', 'podbelohorska' ); ?></p>
			<ul>
				<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Úvod', 'podbelohorska' ); ?></a></li>
				<li><a href="<?php echo esc_url( podbelohorska_news_url() ); ?>"><?php echo esc_html( podbelohorska_news_title() ); ?></a></li>
				<li><a href="<?php echo esc_url( podbelohorska_page_url( 'kontakty' ) ); ?>"><?php esc_html_e( 'Kontakty', 'podbelohorska' ); ?></a></li>
			</ul>
		</div>
	</div>
<?php
get_footer();
