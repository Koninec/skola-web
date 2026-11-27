<?php
/**
 * Stránka nenalezena.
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
			<p><?php esc_html_e( 'Zkuste stránku vyhledat nebo pokračujte přes hlavní menu.', 'podbelohorska' ); ?></p>
			<?php get_search_form(); ?>
			<p>
				<a class="btn" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Na úvodní stránku', 'podbelohorska' ); ?></a>
				<a class="btn" href="<?php echo esc_url( podbelohorska_page_url( 'kontakty' ) ); ?>"><?php esc_html_e( 'Kontakty', 'podbelohorska' ); ?></a>
			</p>
		</div>
	</div>
<?php
get_footer();
