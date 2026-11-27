<?php
/**
 * Základní zabezpečení bez pluginů.
 *
 * - skrytí verze WordPressu (meta generator),
 * - vypnutí XML-RPC (včetně pingbacků),
 * - zamezení zjišťování uživatelských jmen (?author=N, /author/…, REST /wp/v2/users, sitemapa uživatelů, oEmbed),
 * - obecná chybová hláška při přihlášení.
 *
 * Šablona nic z toho nepotřebuje k běhu – jde jen o omezení zbytečně otevřených rozhraní.
 *
 * @package Podbelohorska
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Verze WordPressu v hlavičce stránek a v RSS.
remove_action( 'wp_head', 'wp_generator' );
add_filter( 'the_generator', '__return_empty_string' );

// XML-RPC: vypnout přihlašované metody i pingbacky, odstranit odkazy na rozhraní.
add_filter( 'xmlrpc_enabled', '__return_false' );
add_filter( 'xmlrpc_methods', '__return_empty_array' );
remove_action( 'wp_head', 'rsd_link' );
remove_action( 'wp_head', 'wlwmanifest_link' );

/**
 * Odstraní hlavičku X-Pingback.
 *
 * @param array $headers HTTP hlavičky.
 * @return array
 */
function podbelohorska_remove_pingback_header( $headers ) {
	unset( $headers['X-Pingback'] );
	return $headers;
}
add_filter( 'wp_headers', 'podbelohorska_remove_pingback_header' );

/**
 * Přesměruje ?author=N a archivy autorů na úvodní stránku (dříve než redirect_canonical).
 */
function podbelohorska_block_author_enumeration() {
	if ( is_admin() ) {
		return;
	}
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- jen test existence parametru, hodnota se nepoužívá.
	if ( isset( $_GET['author'] ) || is_author() ) {
		wp_safe_redirect( home_url( '/' ), 301 );
		exit;
	}
}
add_action( 'template_redirect', 'podbelohorska_block_author_enumeration', 1 );

/**
 * REST API: seznam uživatelů jen pro přihlášené (editor bloků ho potřebuje).
 *
 * @param array $endpoints Koncové body.
 * @return array
 */
function podbelohorska_restrict_user_endpoints( $endpoints ) {
	if ( ! is_user_logged_in() ) {
		unset( $endpoints['/wp/v2/users'], $endpoints['/wp/v2/users/(?P<id>[\d]+)'] );
	}
	return $endpoints;
}
add_filter( 'rest_endpoints', 'podbelohorska_restrict_user_endpoints' );

/**
 * Vypne sitemapu uživatelů (wp-sitemap-users-1.xml).
 *
 * @param WP_Sitemaps_Provider|false $provider Poskytovatel.
 * @param string                     $name     Název.
 * @return WP_Sitemaps_Provider|false
 */
function podbelohorska_disable_user_sitemap( $provider, $name ) {
	return 'users' === $name ? false : $provider;
}
add_filter( 'wp_sitemaps_add_provider', 'podbelohorska_disable_user_sitemap', 10, 2 );

/**
 * oEmbed odpověď bez jména a odkazu autora.
 *
 * @param array $data Data odpovědi.
 * @return array
 */
function podbelohorska_oembed_hide_author( $data ) {
	unset( $data['author_name'], $data['author_url'] );
	return $data;
}
add_filter( 'oembed_response_data', 'podbelohorska_oembed_hide_author' );

/**
 * Obecná hláška při neúspěšném přihlášení (neprozradí, zda uživatel existuje).
 *
 * @return string
 */
function podbelohorska_login_errors() {
	return esc_html__( 'Přihlášení se nezdařilo. Zkontrolujte uživatelské jméno a heslo.', 'podbelohorska' );
}
add_filter( 'login_errors', 'podbelohorska_login_errors' );
