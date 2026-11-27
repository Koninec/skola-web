<?php
/**
 * Stránka: hlavička s obrázkem, drobečková navigace, boční podmenu sekce a obsah v .prose.
 *
 * - obrázek hlavičky = náhledový obrázek stránky, jinak vlastní pole „obrazek_hlavicky“,
 * - perex pod nadpisem = stručný výpis (excerpt) stránky,
 * - boční podmenu = podstránky nejvyšší rodičovské stránky (sekce), jinak rozvržení bez postranního panelu,
 * - stránka s podstránkami (např. „O škole“) pod obsahem vypíše karty s odkazy na ně.
 *
 * @package Podbelohorska
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

while ( have_posts() ) :
	the_post();

	$podbelohorska_id        = get_the_ID();
	$podbelohorska_ancestors = array_reverse( get_post_ancestors( $podbelohorska_id ) );
	$podbelohorska_root      = $podbelohorska_ancestors ? (int) $podbelohorska_ancestors[0] : (int) $podbelohorska_id;

	$podbelohorska_crumbs = array( podbelohorska_home_crumb() );
	foreach ( $podbelohorska_ancestors as $podbelohorska_ancestor ) {
		$podbelohorska_crumbs[] = array(
			'label' => get_the_title( $podbelohorska_ancestor ),
			'url'   => get_permalink( $podbelohorska_ancestor ),
		);
	}
	$podbelohorska_crumbs[] = array(
		'label' => get_the_title(),
		'url'   => '',
	);

	podbelohorska_page_head(
		get_the_title(),
		has_excerpt() ? get_the_excerpt() : '',
		podbelohorska_page_image_url( $podbelohorska_id ),
		$podbelohorska_crumbs
	);

	$podbelohorska_with_subnav = podbelohorska_has_subnav( $podbelohorska_root );
	?>
	<div class="container page-layout<?php echo $podbelohorska_with_subnav ? '' : ' no-sidebar'; ?>">
		<?php
		if ( $podbelohorska_with_subnav ) {
			podbelohorska_subnav( $podbelohorska_root );
		}
		?>
		<div class="prose">
			<?php
			the_content();
			wp_link_pages();
			podbelohorska_child_cards( $podbelohorska_id );
			?>
		</div>
	</div>
	<?php
endwhile;

get_footer();
