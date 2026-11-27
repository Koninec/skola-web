<?php
/**
 * Výchozí hodnoty nastavení šablony (Vzhled → Přizpůsobit).
 *
 * @package Podbelohorska
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Výchozí hodnoty – odpovídají statickému webu.
 *
 * @return array<string,string>
 */
function podbelohorska_defaults() {
	$nbsp = "\u{00A0}";

	return array(
		// Kontaktní údaje.
		'address_short'   => 'Podbělohorská 26/720, Praha 5',
		'address_street'  => 'Podbělohorská 26/720',
		'address_city'    => '150 00 Praha 5 - Smíchov',
		'phone_office'    => '774 115 292',
		'phone_director'  => '774 873 763',
		'phone_sd'        => '774 115 293',
		'email'           => 'reditelna@podbelohorska.cz',
		'ic'              => '69781885',
		'izo'             => '600038343',
		'datova_schranka' => 'wvsub7w',
		'edupage_url'     => 'https://portal.edupage.org',
		'facebook_url'    => 'https://www.facebook.com/profile.php?id=61552289922680',
		'praha5_url'      => 'https://www.praha5.cz/stitky/skolstvi/',

		// Úvodní stránka.
		'hero_title'       => 'Dobrý začátek vede k' . $nbsp . 'dobrému konci',
		'hero_text'        => 'Škola I. stupně nad parkem Klamovka – malá škola s' . $nbsp . 'rodinným charakterem v' . $nbsp . 'klidné vilové čtvrti.',
		'hero_button_text' => 'Poznejte naši školu',
		'hero_button_url'  => '#o-skole',
		'hero_image'       => '',
		'about_points'     => "Od I. tříd povinná výuka anglického jazyka.\nKaždá třída vyjíždí jednou za rok na školu v přírodě.\nKvalifikovaný a stabilní pedagogický sbor.",
		'dates'            => implode(
			"\n",
			array(
				'2026-12-15|Vánoční dílny|/vanocni-dilny-2026/|úterý, 16.00–19.00',
				'2026-12-23|Vánoční prázdniny|/info-pro-rodice/skolni-rok/#organizace|do 3. 1. 2027',
				'2027-01-14|Pololetní třídní schůzky|/info-pro-rodice/skolni-rok/#tridni-schuzky|čtvrtek, I.–V. třídy',
				'2027-01-29|Pololetní prázdniny|/info-pro-rodice/skolni-rok/#organizace|pátek',
			)
		),
	);
}

/**
 * Hodnota nastavení šablony s výchozí hodnotou.
 *
 * @param string $key Klíč bez předpony.
 * @return string
 */
function podbelohorska_mod( $key ) {
	$defaults = podbelohorska_defaults();
	$default  = isset( $defaults[ $key ] ) ? $defaults[ $key ] : '';
	$value    = get_theme_mod( 'podbelohorska_' . $key, $default );
	return is_scalar( $value ) ? (string) $value : $default;
}

/**
 * Rozpis zvonění (záložní obsah třetího sloupce patičky).
 *
 * @return array<int,array{0:string,1:string}>
 */
function podbelohorska_bell_schedule() {
	return array(
		array( '1. hodina', '8:00–8:45' ),
		array( '2. hodina', '8:55–9:40' ),
		array( '3. hodina', '10:00–10:45' ),
		array( '4. hodina', '11:00–11:45' ),
		array( '5. hodina', '11:55–12:40' ),
	);
}

/**
 * Struktura záložního menu (když v Vzhled → Menu není přiřazeno žádné menu).
 * Položky odkazují na stránky podle slugu.
 *
 * @return array
 */
function podbelohorska_menu_structure() {
	return array(
		array(
			'label'    => __( 'Aktuálně', 'podbelohorska' ),
			'slug'     => 'aktuality',
			'children' => array(),
		),
		array(
			'label'    => __( 'O škole', 'podbelohorska' ),
			'slug'     => 'o-skole',
			'children' => array(
				'kontakty'           => __( 'Kontakty', 'podbelohorska' ),
				'zakladni-informace' => __( 'Základní informace', 'podbelohorska' ),
				'gdpr'               => __( 'GDPR', 'podbelohorska' ),
				'stiznosti'          => __( 'Stížnosti', 'podbelohorska' ),
			),
		),
		array(
			'label'    => __( 'Zaměstnanci', 'podbelohorska' ),
			'slug'     => 'zamestnanci',
			'children' => array(
				'vedeni-skoly'     => __( 'Vedení školy', 'podbelohorska' ),
				'pedagogicky-sbor' => __( 'Pedagogický sbor', 'podbelohorska' ),
			),
		),
		array(
			'label'    => __( 'Info pro rodiče', 'podbelohorska' ),
			'slug'     => 'info-pro-rodice',
			'children' => array(
				'skolni-rok'   => __( 'Školní rok', 'podbelohorska' ),
				'druzina'      => __( 'Školní družina', 'podbelohorska' ),
				'krouzky'      => __( 'Zájmové kroužky', 'podbelohorska' ),
				'jidelna'      => __( 'Školní jídelna', 'podbelohorska' ),
				'caste-dotazy' => __( 'Časté dotazy', 'podbelohorska' ),
			),
		),
		array(
			'label'    => __( 'Dokumenty ke stažení', 'podbelohorska' ),
			'slug'     => 'dokumenty',
			'children' => array(),
		),
		array(
			'label'    => __( 'Fotogalerie', 'podbelohorska' ),
			'slug'     => 'fotogalerie',
			'children' => array(),
		),
	);
}

/**
 * Záložní menu patičky.
 *
 * @return array<string,string> slug => popisek
 */
function podbelohorska_footer_menu_structure() {
	return array(
		'aktuality'       => __( 'Aktuálně', 'podbelohorska' ),
		'o-skole'         => __( 'O škole', 'podbelohorska' ),
		'kontakty'        => __( 'Kontakty', 'podbelohorska' ),
		'zamestnanci'     => __( 'Zaměstnanci', 'podbelohorska' ),
		'info-pro-rodice' => __( 'Info pro rodiče', 'podbelohorska' ),
		'dokumenty'       => __( 'Dokumenty ke stažení', 'podbelohorska' ),
		'fotogalerie'     => __( 'Fotogalerie', 'podbelohorska' ),
		'gdpr'            => __( 'GDPR', 'podbelohorska' ),
	);
}
