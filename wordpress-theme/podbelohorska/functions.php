<?php
/**
 * Funkce šablony Podbělohorská.
 *
 * Šablona nevyžaduje žádné pluginy ani externí PHP knihovny.
 *
 * @package Podbelohorska
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'PODBELOHORSKA_VERSION', '1.0' );

require_once get_template_directory() . '/inc/defaults.php';
require_once get_template_directory() . '/inc/template-tags.php';
require_once get_template_directory() . '/inc/class-podbelohorska-walker-nav-menu.php';
require_once get_template_directory() . '/inc/class-podbelohorska-walker-subnav.php';
require_once get_template_directory() . '/inc/customizer.php';
require_once get_template_directory() . '/inc/security.php';

if ( ! isset( $content_width ) ) {
	$content_width = 860; // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited
}

/**
 * Podpora funkcí šablony, menu a styly editoru.
 */
function podbelohorska_setup() {
	load_theme_textdomain( 'podbelohorska', get_template_directory() . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support(
		'html5',
		array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' )
	);
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 120,
			'width'       => 120,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'editor-styles' );
	add_editor_style( array( podbelohorska_fonts_url(), 'style.css', 'assets/css/editor-style.css' ) );

	register_nav_menus(
		array(
			'primary' => __( 'Hlavní menu', 'podbelohorska' ),
			'footer'  => __( 'Patička', 'podbelohorska' ),
		)
	);

	// Stručný výpis (perex) u stránek = text pod nadpisem v hlavičce stránky.
	add_post_type_support( 'page', 'excerpt' );
}
add_action( 'after_setup_theme', 'podbelohorska_setup' );

/**
 * Adresa stylu Google Fonts (Noto Sans 400/700/900).
 *
 * @return string
 */
function podbelohorska_fonts_url() {
	return 'https://fonts.googleapis.com/css2?family=Noto+Sans:wght@400;700;900&display=swap';
}

/**
 * Styly a skripty.
 */
function podbelohorska_enqueue_assets() {
	wp_enqueue_style( 'podbelohorska-fonts', podbelohorska_fonts_url(), array(), null ); // phpcs:ignore WordPress.WP.EnqueuedResourceParameters.MissingVersion
	wp_enqueue_style( 'podbelohorska-style', get_template_directory_uri() . '/style.css', array( 'podbelohorska-fonts' ), PODBELOHORSKA_VERSION );
	wp_enqueue_style( 'podbelohorska-wordpress', get_template_directory_uri() . '/assets/css/wordpress.css', array( 'podbelohorska-style' ), PODBELOHORSKA_VERSION );
	wp_enqueue_script( 'podbelohorska-script', get_template_directory_uri() . '/assets/js/script.js', array(), PODBELOHORSKA_VERSION, true );
}
add_action( 'wp_enqueue_scripts', 'podbelohorska_enqueue_assets' );

/**
 * Preconnect na servery Google Fonts (stejně jako statický web).
 *
 * @param array  $urls          Adresy.
 * @param string $relation_type Typ vztahu.
 * @return array
 */
function podbelohorska_resource_hints( $urls, $relation_type ) {
	if ( 'preconnect' === $relation_type && wp_style_is( 'podbelohorska-fonts', 'queue' ) ) {
		$urls[] = 'https://fonts.googleapis.com';
		$urls[] = array(
			'href' => 'https://fonts.gstatic.com',
			'crossorigin',
		);
	}
	return $urls;
}
add_filter( 'wp_resource_hints', 'podbelohorska_resource_hints', 10, 2 );

/**
 * Oblast widgetů v patičce (třetí sloupec). Prázdná = rozpis zvonění.
 */
function podbelohorska_widgets_init() {
	register_sidebar(
		array(
			'name'          => __( 'Patička – třetí sloupec', 'podbelohorska' ),
			'id'            => 'footer-1',
			'description'   => __( 'Obsah třetího sloupce patičky. Pokud zde není žádný widget, zobrazí se rozpis zvonění.', 'podbelohorska' ),
			'before_widget' => '<div id="%1$s" class="widget %2$s">',
			'after_widget'  => '</div>',
			'before_title'  => '<h2 class="footer-title">',
			'after_title'   => '</h2>',
		)
	);
}
add_action( 'widgets_init', 'podbelohorska_widgets_init' );

/**
 * Délka automatického výpisu (počet slov).
 *
 * @return int
 */
function podbelohorska_excerpt_length() {
	return 30;
}
add_filter( 'excerpt_length', 'podbelohorska_excerpt_length' );

/**
 * Zakončení automatického výpisu.
 *
 * @return string
 */
function podbelohorska_excerpt_more() {
	return '…';
}
add_filter( 'excerpt_more', 'podbelohorska_excerpt_more' );

/**
 * Web školy nepoužívá komentáře – vypnout je i zpětné odkazy (méně spamu).
 */
add_filter( 'comments_open', '__return_false', 20 );
add_filter( 'pings_open', '__return_false', 20 );

/**
 * Meta popis stránky z perexu (stručného výpisu) nebo z popisu webu.
 */
function podbelohorska_meta_description() {
	$description = '';
	if ( is_front_page() ) {
		$description = get_bloginfo( 'description' );
	} elseif ( is_home() ) {
		$posts_page = (int) get_option( 'page_for_posts' );
		if ( $posts_page && has_excerpt( $posts_page ) ) {
			$description = get_the_excerpt( $posts_page );
		}
	} elseif ( is_singular() ) {
		$post_id = get_queried_object_id();
		if ( $post_id && has_excerpt( $post_id ) ) {
			$description = get_the_excerpt( $post_id );
		}
	}
	$description = trim( wp_strip_all_tags( (string) $description ) );
	if ( '' !== $description ) {
		echo '<meta name="description" content="' . esc_attr( $description ) . '">' . "\n";
	}
}
add_action( 'wp_head', 'podbelohorska_meta_description', 1 );

/**
 * Zkratka [skola pole="ic"] vypíše údaj z Přizpůsobit → Kontaktní údaje školy.
 *
 * @param array $atts Atributy.
 * @return string
 */
function podbelohorska_shortcode( $atts ) {
	$atts    = shortcode_atts( array( 'pole' => '' ), $atts, 'skola' );
	$allowed = array( 'address_short', 'address_street', 'address_city', 'phone_office', 'phone_director', 'phone_sd', 'email', 'ic', 'izo', 'datova_schranka' );
	if ( ! in_array( $atts['pole'], $allowed, true ) ) {
		return '';
	}
	return esc_html( podbelohorska_mod( $atts['pole'] ) );
}
add_shortcode( 'skola', 'podbelohorska_shortcode' );
