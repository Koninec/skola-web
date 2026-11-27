<?php
/**
 * Stránka – jako page.njk webu Eleventy: hlavička s obrázkem a drobečkovou navigací,
 * boční podmenu sekce a obsah v .prose.
 *
 * - sekce = položka hlavního menu, jejíž podmenu obsahuje tuto stránku (Vzhled → Menu);
 *   podle ní se skládá drobečková navigace (Úvod › O škole › Kontakty) a boční podmenu,
 *   stránka mimo podmenu se zobrazí bez postranního panelu,
 * - podstránka stránky Aktuality (Archiv aktualit) dostane podmenu „Školní roky“,
 * - obrázek hlavičky = náhledový obrázek stránky, jinak vlastní pole „obrazek_hlavicky“,
 * - perex pod nadpisem = stručný výpis (excerpt) stránky.
 *
 * @package Podbelohorska
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

while ( have_posts() ) :
	the_post();

	$podbelohorska_id      = get_the_ID();
	$podbelohorska_section = podbelohorska_nav_section( $podbelohorska_id );
	$podbelohorska_parent  = (int) wp_get_post_parent_id( $podbelohorska_id );
	$podbelohorska_in_news = $podbelohorska_parent && podbelohorska_news_page_id() === $podbelohorska_parent;

	$podbelohorska_crumbs = array( podbelohorska_home_crumb() );
	if ( $podbelohorska_section ) {
		$podbelohorska_crumbs[] = array(
			'label' => $podbelohorska_section['title'],
			'url'   => $podbelohorska_section['url'],
		);
	} else {
		foreach ( array_reverse( get_post_ancestors( $podbelohorska_id ) ) as $podbelohorska_ancestor ) {
			$podbelohorska_crumbs[] = array(
				'label' => get_the_title( $podbelohorska_ancestor ),
				'url'   => get_permalink( $podbelohorska_ancestor ),
			);
		}
	}
	$podbelohorska_crumbs[] = array(
		'label' => get_the_title(),
		'url'   => '',
	);

	$podbelohorska_image = podbelohorska_page_image_url( $podbelohorska_id );
	if ( '' === $podbelohorska_image && $podbelohorska_in_news ) {
		$podbelohorska_image = podbelohorska_page_image_url( $podbelohorska_parent );
	}

	podbelohorska_page_head(
		get_the_title(),
		has_excerpt() ? get_the_excerpt() : '',
		$podbelohorska_image,
		$podbelohorska_crumbs
	);

	$podbelohorska_with_subnav = $podbelohorska_in_news || ( $podbelohorska_section && ! empty( $podbelohorska_section['children'] ) );
	?>
	<div class="container page-layout<?php echo $podbelohorska_with_subnav ? '' : ' no-sidebar'; ?>">
		<?php
		if ( $podbelohorska_in_news ) {
			podbelohorska_news_subnav();
		} elseif ( $podbelohorska_with_subnav ) {
			podbelohorska_section_subnav( $podbelohorska_section, $podbelohorska_id );
		}
		?>
		<div class="prose">
			<?php
			the_content();
			wp_link_pages();
			?>
		</div>
	</div>
	<?php
endwhile;

get_footer();
