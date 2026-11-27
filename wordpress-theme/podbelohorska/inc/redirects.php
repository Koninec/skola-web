<?php
/**
 * Trvalá přesměrování (301) starých adres.
 *
 * 1. Adresy starého webu (*.php) → nové stránky; seznam = cms-static/src/_redirects
 *    (viz podbelohorska_legacy_redirects() v inc/defaults.php).
 * 2. Adresy článků webu Eleventy /aktuality/<slug>/ → trvalý odkaz článku ve WordPressu (/<slug>/),
 *    jen pokud taková adresa ve WordPressu neexistuje (404) a článek se stejným slugem ano.
 *
 * Na hostingu s Apache lze totéž nastavit i v .htaccess (wordpress-theme/htaccess-redirects.txt) –
 * přesměrování pak proběhne ještě před spuštěním WordPressu. Obojí najednou nevadí.
 *
 * @package Podbelohorska
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Cesta požadavku relativně ke kořeni WordPressu, bez úvodního lomítka a bez parametrů.
 *
 * @return string
 */
function podbelohorska_request_path() {
	if ( empty( $_SERVER['REQUEST_URI'] ) ) {
		return '';
	}
	$uri  = wp_unslash( $_SERVER['REQUEST_URI'] ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- jen se porovnává s pevným seznamem.
	$path = wp_parse_url( (string) $uri, PHP_URL_PATH );
	if ( ! is_string( $path ) ) {
		return '';
	}
	$path = rawurldecode( $path );
	$home = wp_parse_url( home_url( '/' ), PHP_URL_PATH );
	$home = is_string( $home ) ? $home : '/';
	if ( 0 === strpos( $path, $home ) ) {
		$path = substr( $path, strlen( $home ) );
	}
	return ltrim( $path, '/' );
}

/**
 * Provede přesměrování, pokud adresa odpovídá staré adrese.
 */
function podbelohorska_legacy_redirect() {
	if ( is_admin() || wp_doing_ajax() || ( defined( 'REST_REQUEST' ) && REST_REQUEST ) ) {
		return;
	}
	$path = strtolower( podbelohorska_request_path() );
	if ( '' === $path ) {
		return;
	}

	$map = podbelohorska_legacy_redirects();
	if ( isset( $map[ $path ] ) ) {
		// index.php s parametry (?p=…, ?page_id=…) používá WordPress sám – nepřesměrovávat.
		if ( 'index.php' === $path && ! empty( $_SERVER['QUERY_STRING'] ) ) {
			return;
		}
		$slug   = $map[ $path ];
		$target = '' === $slug ? home_url( '/' ) : podbelohorska_page_url( $slug );
		wp_safe_redirect( $target, 301, 'Podbelohorska' );
		exit;
	}

	// Články webu Eleventy: /aktuality/<slug>/ → /<slug>/.
	if ( is_404() && preg_match( '#^aktuality/([a-z0-9-]+)/?$#', $path, $match ) ) {
		$posts = get_posts(
			array(
				'post_type'      => 'post',
				'name'           => $match[1],
				'post_status'    => 'publish',
				'posts_per_page' => 1,
				'no_found_rows'  => true,
			)
		);
		if ( $posts ) {
			wp_safe_redirect( get_permalink( $posts[0] ), 301, 'Podbelohorska' );
			exit;
		}
	}
}
add_action( 'template_redirect', 'podbelohorska_legacy_redirect', 1 );
