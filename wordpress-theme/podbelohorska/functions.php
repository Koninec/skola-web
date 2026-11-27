<?php
/**
 * Funkce šablony Podbělohorská.
 *
 * Šablona nevyžaduje žádné pluginy ani externí PHP knihovny. Vzhled a značkování odpovídají
 * webu Eleventy + Decap CMS (cms-static), styl a skript jsou jeho přesné kopie.
 *
 * @package Podbelohorska
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'PODBELOHORSKA_VERSION', '2.0' );

require_once get_template_directory() . '/inc/defaults.php';
require_once get_template_directory() . '/inc/template-tags.php';
require_once get_template_directory() . '/inc/class-podbelohorska-walker-nav-menu.php';
require_once get_template_directory() . '/inc/customizer.php';
require_once get_template_directory() . '/inc/redirects.php';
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
	add_editor_style( array( podbelohorska_fonts_url(), 'assets/style.css', 'assets/css/editor-style.css' ) );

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
 * Adresa stylu Google Fonts (Noto Sans 400/700/900) – stejně jako web Eleventy.
 *
 * @return string
 */
function podbelohorska_fonts_url() {
	return 'https://fonts.googleapis.com/css2?family=Noto+Sans:wght@400;700;900&display=swap';
}

/**
 * Styly a skripty. assets/style.css a assets/script.js jsou kopie cms-static/src/assets
 * (viz tools/build_zip.py), style.css v kořeni šablony obsahuje jen hlavičku šablony.
 */
function podbelohorska_enqueue_assets() {
	$dir = get_template_directory_uri();
	wp_enqueue_style( 'podbelohorska-fonts', podbelohorska_fonts_url(), array(), null ); // phpcs:ignore WordPress.WP.EnqueuedResourceParameters.MissingVersion
	wp_enqueue_style( 'podbelohorska-style', $dir . '/assets/style.css', array( 'podbelohorska-fonts' ), PODBELOHORSKA_VERSION );
	wp_enqueue_style( 'podbelohorska-wordpress', $dir . '/assets/css/wordpress.css', array( 'podbelohorska-style' ), PODBELOHORSKA_VERSION );
	wp_enqueue_script( 'podbelohorska-script', $dir . '/assets/script.js', array(), PODBELOHORSKA_VERSION, true );
}
add_action( 'wp_enqueue_scripts', 'podbelohorska_enqueue_assets' );

/**
 * Preconnect na servery Google Fonts (stejně jako web Eleventy).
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
 * Oddělovač v titulku stránky: „Kontakty – ZŠ Podbělohorská“.
 *
 * @return string
 */
function podbelohorska_title_separator() {
	return '–';
}
add_filter( 'document_title_separator', 'podbelohorska_title_separator' );

/**
 * Titulek: úvodní stránka z Přizpůsobit, ostatní „Název – web“ (bez popisu webu).
 *
 * @param array $parts Části titulku.
 * @return array
 */
function podbelohorska_title_parts( $parts ) {
	if ( is_front_page() ) {
		$home_title = podbelohorska_mod( 'home_title' );
		if ( '' !== $home_title ) {
			return array( 'title' => $home_title );
		}
	}
	if ( is_404() ) {
		$parts['title'] = __( 'Stránka nenalezena', 'podbelohorska' );
	}
	unset( $parts['tagline'] );
	return $parts;
}
add_filter( 'document_title_parts', 'podbelohorska_title_parts' );

/**
 * Bez automatické „typografie“ WordPressu (wptexturize): obsah z webu Eleventy už má správné
 * uvozovky a pomlčky a WordPress by např. „Praha 5 - Smíchov“ změnil na „Praha 5 – Smíchov“.
 */
add_filter( 'run_wptexturize', '__return_false' );

/**
 * Výpis aktualit (stránka pro příspěvky) zobrazuje všechny články najednou, seskupené podle
 * školních roků – boční podmenu odkazuje na kotvy roků na téže stránce (jako web Eleventy).
 *
 * @param WP_Query $query Dotaz.
 */
function podbelohorska_pre_get_posts( $query ) {
	if ( ! is_admin() && $query->is_main_query() && $query->is_home() ) {
		$query->set( 'posts_per_page', -1 );
		$query->set( 'ignore_sticky_posts', true );
	}
}
add_action( 'pre_get_posts', 'podbelohorska_pre_get_posts' );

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
 * Meta popis stránky: vlastní pole „popis“, jinak stručný výpis; úvodní stránka z Přizpůsobit;
 * článek bez popisu „Název – aktuality ZŠ Podbělohorská“ (jako web Eleventy).
 */
function podbelohorska_meta_description() {
	$description = '';
	$post_id     = 0;
	if ( is_front_page() ) {
		$description = podbelohorska_mod( 'home_description' );
		if ( '' === $description ) {
			$description = get_bloginfo( 'description' );
		}
	} elseif ( is_home() ) {
		$post_id = podbelohorska_news_page_id();
	} elseif ( is_singular() ) {
		$post_id = (int) get_queried_object_id();
	} elseif ( is_404() ) {
		$description = __( 'Požadovaná stránka na webu ZŠ Podbělohorská neexistuje nebo byla přesunuta.', 'podbelohorska' );
	}
	if ( $post_id ) {
		$description = (string) get_post_meta( $post_id, 'popis', true );
		if ( '' === trim( $description ) && has_excerpt( $post_id ) ) {
			$description = get_the_excerpt( $post_id );
		}
		if ( '' === trim( $description ) && 'post' === get_post_type( $post_id ) ) {
			/* translators: %s: název článku */
			$description = sprintf( __( '%s – aktuality ZŠ Podbělohorská', 'podbelohorska' ), get_the_title( $post_id ) );
		}
	}
	$description = trim( wp_strip_all_tags( (string) $description ) );
	if ( '' !== $description ) {
		echo '<meta name="description" content="' . esc_attr( $description ) . '">' . "\n";
	}
}
add_action( 'wp_head', 'podbelohorska_meta_description', 1 );

/**
 * Zkratka [skola pole="ic"] vypíše údaj z Přizpůsobit → Kontakty a údaje školy
 * (obdoba zápisu {{ site.ico }} na webu Eleventy). S odkaz="1" vypíše telefon/e-mail jako odkaz.
 *
 * @param array $atts Atributy.
 * @return string
 */
function podbelohorska_shortcode( $atts ) {
	$atts = shortcode_atts(
		array(
			'pole'  => '',
			'odkaz' => '',
		),
		$atts,
		'skola'
	);
	if ( ! in_array( $atts['pole'], podbelohorska_contact_keys(), true ) ) {
		return '';
	}
	$value = podbelohorska_mod( $atts['pole'] );
	if ( '' === $value || '' === $atts['odkaz'] || '0' === $atts['odkaz'] ) {
		return esc_html( $value );
	}
	if ( false !== strpos( $value, '@' ) ) {
		return podbelohorska_get_email_link( $value );
	}
	if ( 0 === strpos( $value, 'http' ) ) {
		return sprintf( '<a href="%1$s">%2$s</a>', esc_url( $value ), esc_html( $value ) );
	}
	return podbelohorska_get_phone_link( $value );
}
add_shortcode( 'skola', 'podbelohorska_shortcode' );

/**
 * Zkratka [skola_zvoneni] – řádky tabulky zvonění (<tr>…</tr>), s format="seznam" položky <li>.
 * Obdoba {{ site.zvoneni | radky }} / {{ site.zvoneni | seznam }} na webu Eleventy.
 *
 * @param array $atts Atributy.
 * @return string
 */
function podbelohorska_bell_shortcode( $atts ) {
	$atts = shortcode_atts( array( 'format' => 'radky' ), $atts, 'skola_zvoneni' );
	$out  = '';
	foreach ( podbelohorska_bell_schedule() as $row ) {
		if ( 'seznam' === $atts['format'] ) {
			$out .= '<li>' . esc_html( $row[0] ) . ' ' . esc_html( $row[1] ) . '</li>';
		} else {
			$out .= '<tr><th scope="row">' . esc_html( $row[0] ) . '</th><td>' . esc_html( $row[1] ) . '</td></tr>';
		}
	}
	return $out;
}
add_shortcode( 'skola_zvoneni', 'podbelohorska_bell_shortcode' );
