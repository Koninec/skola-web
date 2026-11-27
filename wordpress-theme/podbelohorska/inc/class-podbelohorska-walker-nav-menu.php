<?php
/**
 * Walker pro menu se značkováním statického webu.
 *
 * Výstup:
 *   <ul class="menu">
 *     <li><a href="…">Aktuálně</a></li>
 *     <li class="has-sub is-active"><a href="…">O škole</a>
 *       <ul class="submenu"><li><a href="…" aria-current="page">Kontakty</a></li></ul>
 *     </li>
 *   </ul>
 *
 * - li.has-sub = položka s podmenu, ul.submenu = podmenu,
 * - aria-current="page" na odkazu aktuální stránky,
 * - is-active na položce nejvyšší úrovně, v jejíž větvi je aktuální stránka.
 * Generované třídy WordPressu (menu-item-*, current-*) se nevypisují; vlastní CSS třídy
 * zadané v administraci menu zůstávají.
 *
 * S parametrem $plain = true (menu patičky) se vypisují jen <li><a href="…">…</a></li> bez
 * zvýraznění – stejně jako patička webu Eleventy.
 *
 * @package Podbelohorska
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class Podbelohorska_Walker_Nav_Menu
 */
class Podbelohorska_Walker_Nav_Menu extends Walker_Nav_Menu {

	/**
	 * Jednoduchý výpis bez zvýraznění aktuální stránky (patička).
	 *
	 * @var bool
	 */
	protected $plain = false;

	/**
	 * Konstruktor.
	 *
	 * @param bool $plain Jednoduchý výpis (patička).
	 */
	public function __construct( $plain = false ) {
		$this->plain = (bool) $plain;
	}

	/**
	 * Začátek podmenu.
	 *
	 * @param string   $output Výstup.
	 * @param int      $depth  Hloubka.
	 * @param stdClass $args   Argumenty.
	 */
	public function start_lvl( &$output, $depth = 0, $args = null ) {
		$output .= "\n<ul class=\"submenu\">\n";
	}

	/**
	 * Konec podmenu.
	 *
	 * @param string   $output Výstup.
	 * @param int      $depth  Hloubka.
	 * @param stdClass $args   Argumenty.
	 */
	public function end_lvl( &$output, $depth = 0, $args = null ) {
		$output .= "</ul>\n";
	}

	/**
	 * Začátek položky.
	 *
	 * @param string   $output            Výstup.
	 * @param WP_Post  $data_object       Položka menu.
	 * @param int      $depth             Hloubka.
	 * @param stdClass $args              Argumenty.
	 * @param int      $current_object_id ID aktuální položky.
	 */
	public function start_el( &$output, $data_object, $depth = 0, $args = null, $current_object_id = 0 ) {
		$item       = $data_object;
		$wp_classes = empty( $item->classes ) ? array() : array_filter( (array) $item->classes );
		$max_depth  = ( is_object( $args ) && isset( $args->depth ) ) ? (int) $args->depth : 0;

		// Podmenu se vykreslí jen tehdy, když to dovolí hloubka menu (depth 0 = neomezeně).
		$has_children = in_array( 'menu-item-has-children', $wp_classes, true ) && ( 0 === $max_depth || (int) $depth + 1 < $max_depth );
		$is_current   = in_array( 'current-menu-item', $wp_classes, true );
		$in_branch    = (bool) array_intersect( array( 'current-menu-ancestor', 'current-menu-parent', 'current_page_ancestor' ), $wp_classes );

		// Stránka pro příspěvky dostane current_page_parent i na 404/hledání – zvýraznit jen u článků a jejich archivů.
		if ( in_array( 'current_page_parent', $wp_classes, true ) && ( is_singular( 'post' ) || is_category() || is_tag() || is_date() ) ) {
			$in_branch = true;
		}
		// Podstránka stránky v menu (např. Archiv aktualit pod Aktualitami).
		if ( ! $in_branch && is_page() && 'post_type' === $item->type && in_array( (int) $item->object_id, array_map( 'intval', get_post_ancestors( get_queried_object_id() ) ), true ) ) {
			$in_branch = true;
		}

		if ( $this->plain ) {
			$is_current = false;
			$in_branch  = false;
		}

		$classes = array();
		if ( $has_children ) {
			$classes[] = 'has-sub';
		}

		$aria_current = false;
		if ( 0 === (int) $depth && $has_children ) {
			// Nejvyšší úroveň s podmenu: zvýraznit třídou, aria-current patří odkazu v podmenu.
			if ( $is_current || $in_branch ) {
				$classes[] = 'is-active';
			}
		} elseif ( $is_current ) {
			$aria_current = true;
		} elseif ( 0 === (int) $depth && $in_branch ) {
			$classes[] = 'is-active';
		}

		// Vlastní třídy z administrace menu (bez generovaných tříd WordPressu).
		foreach ( $wp_classes as $class ) {
			if ( ! preg_match( '/^(menu-item|current|page_item|page-item)/', $class ) ) {
				$classes[] = $class;
			}
		}
		$classes = array_unique( $classes );

		$output .= '<li' . ( $classes ? ' class="' . esc_attr( implode( ' ', $classes ) ) . '"' : '' ) . '>';

		$atts = array(
			'href'         => ! empty( $item->url ) ? $item->url : '',
			'target'       => ! empty( $item->target ) ? $item->target : '',
			'rel'          => ! empty( $item->xfn ) ? $item->xfn : '',
			'title'        => ! empty( $item->attr_title ) ? $item->attr_title : '',
			'aria-current' => $aria_current ? 'page' : '',
		);
		if ( '_blank' === $atts['target'] && '' === $atts['rel'] ) {
			$atts['rel'] = 'noopener';
		}

		$attributes = '';
		foreach ( $atts as $name => $value ) {
			if ( '' === $value ) {
				continue;
			}
			$value       = 'href' === $name ? esc_url( $value ) : esc_attr( $value );
			$attributes .= ' ' . $name . '="' . $value . '"';
		}

		/** This filter is documented in wp-includes/post-template.php */
		$title = apply_filters( 'the_title', $item->title, $item->ID );
		/** This filter is documented in wp-includes/class-walker-nav-menu.php */
		$title = apply_filters( 'nav_menu_item_title', $title, $item, $args, $depth );

		$output .= '<a' . $attributes . '>' . wp_kses_post( $title ) . '</a>';
	}

	/**
	 * Konec položky.
	 *
	 * @param string   $output      Výstup.
	 * @param WP_Post  $data_object Položka menu.
	 * @param int      $depth       Hloubka.
	 * @param stdClass $args        Argumenty.
	 */
	public function end_el( &$output, $data_object, $depth = 0, $args = null ) {
		$output .= "</li>\n";
	}
}
