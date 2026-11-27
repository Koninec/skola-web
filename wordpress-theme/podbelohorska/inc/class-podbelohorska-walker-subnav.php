<?php
/**
 * Walker pro wp_list_pages() v bočním podmenu (.subnav).
 *
 * Výstup: <li><a href="…" aria-current="page">Název</a></li>, vnořená úroveň v <ul>.
 *
 * @package Podbelohorska
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class Podbelohorska_Walker_Subnav
 */
class Podbelohorska_Walker_Subnav extends Walker_Page {

	/**
	 * Začátek vnořené úrovně.
	 *
	 * @param string $output Výstup.
	 * @param int    $depth  Hloubka.
	 * @param array  $args   Argumenty.
	 */
	public function start_lvl( &$output, $depth = 0, $args = array() ) {
		$output .= '<ul>';
	}

	/**
	 * Konec vnořené úrovně.
	 *
	 * @param string $output Výstup.
	 * @param int    $depth  Hloubka.
	 * @param array  $args   Argumenty.
	 */
	public function end_lvl( &$output, $depth = 0, $args = array() ) {
		$output .= '</ul>';
	}

	/**
	 * Začátek položky.
	 *
	 * @param string  $output            Výstup.
	 * @param WP_Post $data_object       Stránka.
	 * @param int     $depth             Hloubka.
	 * @param array   $args              Argumenty.
	 * @param int     $current_object_id ID aktuální stránky.
	 */
	public function start_el( &$output, $data_object, $depth = 0, $args = array(), $current_object_id = 0 ) {
		$page       = $data_object;
		$is_current = (int) $current_object_id === (int) $page->ID;
		/** This filter is documented in wp-includes/post-template.php */
		$title = apply_filters( 'the_title', $page->post_title, $page->ID );

		$output .= sprintf(
			'<li><a href="%1$s"%2$s>%3$s</a>',
			esc_url( get_permalink( $page->ID ) ),
			$is_current ? ' aria-current="page"' : '',
			esc_html( wp_strip_all_tags( $title ) )
		);
	}

	/**
	 * Konec položky.
	 *
	 * @param string  $output      Výstup.
	 * @param WP_Post $data_object Stránka.
	 * @param int     $depth       Hloubka.
	 * @param array   $args        Argumenty.
	 */
	public function end_el( &$output, $data_object, $depth = 0, $args = array() ) {
		$output .= "</li>\n";
	}
}
