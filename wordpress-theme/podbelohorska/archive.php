<?php
/**
 * Archivy (rubriky, štítky, data): stejný výpis jako stránka Aktuality.
 *
 * @package Podbelohorska
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$podbelohorska_title = wp_strip_all_tags( get_the_archive_title() );
if ( is_category() || is_tag() || is_tax() ) {
	$podbelohorska_title = single_term_title( '', false );
}

podbelohorska_page_head(
	$podbelohorska_title,
	wp_strip_all_tags( get_the_archive_description() ),
	podbelohorska_page_image_url( (int) get_option( 'page_for_posts' ) ),
	array(
		podbelohorska_home_crumb(),
		array(
			'label' => podbelohorska_news_title(),
			'url'   => podbelohorska_news_url(),
		),
		array(
			'label' => $podbelohorska_title,
			'url'   => '',
		),
	)
);

get_template_part( 'template-parts/news', 'list' );

get_footer();
