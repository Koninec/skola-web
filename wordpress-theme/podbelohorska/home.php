<?php
/**
 * Stránka pro příspěvky (Aktuality): plné články seskupené podle školních roků (září–srpen).
 *
 * Nadpis, perex a obrázek hlavičky se berou ze stránky nastavené jako „Stránka pro příspěvky“.
 *
 * @package Podbelohorska
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$podbelohorska_posts_page = podbelohorska_news_page_id();
$podbelohorska_title      = podbelohorska_news_title();
$podbelohorska_lead       = ( $podbelohorska_posts_page && has_excerpt( $podbelohorska_posts_page ) )
	? get_the_excerpt( $podbelohorska_posts_page )
	: __( 'Novinky, pozvánky a ohlédnutí za akcemi Základní školy Podbělohorská.', 'podbelohorska' );

podbelohorska_page_head(
	$podbelohorska_title,
	$podbelohorska_lead,
	podbelohorska_page_image_url( $podbelohorska_posts_page ),
	array(
		podbelohorska_home_crumb(),
		array(
			'label' => $podbelohorska_title,
			'url'   => '',
		),
	)
);

get_template_part( 'template-parts/news', 'list' );

get_footer();
