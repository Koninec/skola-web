<?php
/**
 * Výchozí hodnoty nastavení šablony (Vzhled → Přizpůsobit).
 *
 * Hodnoty odpovídají datům webu Eleventy + Decap CMS (cms-static/src/_data):
 * site.json (kontakty, rychlý kontakt, zvonění, patička), home.json (úvodní stránka)
 * a terminy.json (nejbližší termíny).
 *
 * @package Podbelohorska
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Výchozí hodnoty.
 *
 * @return array<string,string>
 */
function podbelohorska_defaults() {
	return array(
		// Kontaktní a identifikační údaje (site.json).
		'full_name'        => 'Základní škola Praha 5 - Smíchov, Podbělohorská 26/720, příspěvková organizace',
		'address_short'    => 'Podbělohorská 26/720, Praha 5',
		'address_street'   => 'Podbělohorská 26/720',
		'address_city'     => '150 00 Praha 5 - Smíchov',
		'email'            => 'reditelna@podbelohorska.cz',
		'phone_office'     => '774 115 292',
		'phone_director'   => '774 873 763',
		'phone_landline'   => '257 211 633',
		'email_office'     => 'hospodarka@podbelohorska.cz',
		'phone_deputy'     => '774 115 290',
		'email_deputy'     => 'levickova.sarka@podbelohorska.cz',
		'phone_sd_head'    => '774 115 293',
		'email_sd_head'    => 'vedoucidruziny@podbelohorska.cz',
		'phone_sd1'        => '774 115 294',
		'phone_sd2'        => '774 115 291',
		'phone_sd4'        => '720 845 218',
		'phone_sd5'        => '720 845 261',
		'phone_kitchen'    => '731 485 166',
		'email_kitchen'    => 'kuchyne.podlipkami@seznam.cz',
		'ic'               => '69781885',
		'izo'              => '600038343',
		'datova_schranka'  => 'wvsub7w',
		'edupage_url'      => 'https://portal.edupage.org',
		'praha5_url'       => 'https://www.praha5.cz/potrebuji-zaridit/materske-skoly-zakladni-skoly/',
		'facebook_url'     => 'https://www.facebook.com/profile.php?id=61552289922680',
		'logo_alt'         => 'Logo školy – lvíče s tužkou',

		// Rychlý kontakt na úvodní stránce: „role|údaj“, údaj = klíč telefonu (phone_…) nebo přímo číslo.
		'quick_contacts'   => "Kancelář|phone_office\nŘeditel|phone_director\nVedoucí ŠD|phone_sd_head",

		// Zvonění (patička; v textu stránek zkratkou [skola_zvoneni]): „hodina|čas“.
		'zvoneni'          => "1. hodina|8:00–8:45\n2. hodina|8:55–9:40\n3. hodina|10:00–10:45\n4. hodina|11:00–11:45\n5. hodina|11:55–12:40",

		// Řádek pod patičkou (povolené jednoduché HTML – odkazy).
		'footer_note'      => '© ZŠ Podbělohorská · Ilustrační fotografie: <a href="https://unsplash.com" target="_blank" rel="noopener">Unsplash</a>',

		// Úvodní stránka (home.json).
		'home_title'       => 'ZŠ Podbělohorská – Základní škola Praha 5 - Smíchov',
		'home_description' => 'Základní škola Praha 5 - Smíchov, Podbělohorská 26/720. Škola I. stupně nad parkem Klamovka.',
		'hero_title'       => 'Dobrý začátek vede k dobrému konci',
		'hero_text'        => 'Škola I. stupně nad parkem Klamovka – malá škola s rodinným charakterem v klidné vilové čtvrti.',
		'hero_button_text' => 'Poznejte naši školu',
		'hero_button_url'  => '#o-skole',
		'hero_image'       => '',
		// Dlaždice: „název|odkaz|obrázek“ (obrázek nepovinný – jinak ilustrační fotografie ze stylu).
		'tiles'            => "Školní rok|/skolni-rok/\nŠkolní jídelna|/jidelna/\nŠkolní družina|/druzina/\nFotogalerie|/fotogalerie/",
		'about_title'      => 'O škole',
		'about_text'       => 'Jsme škola I. stupně 1.-5. ročník. Do areálu školy patří zahrada se školním hřištěm, pavilon I. tříd a tělocvična, vše v pěkném klidném prostředí vilové čtvrti nad parkem Klamovka.',
		'about_points'     => "Od I. tříd povinná výuka anglického jazyka.\nKaždá třída vyjíždí jednou za rok na školu v přírodě.\nKvalifikovaný a stabilní pedagogický sbor.",
		'about_button'     => 'Více o škole',
		'about_url'        => '/zakladni-informace/',
		'news_title'       => 'Aktuality',
		'news_more'        => 'Všechny aktuality',
		'dates_title'      => 'Nejbližší termíny',
		'dates_more'       => 'Celý školní rok',
		'dates_more_url'   => '/skolni-rok/',
		'dates_empty'      => 'Další termíny zveřejníme brzy.',
		'contact_title'    => 'Rychlý kontakt',
		'contact_more'     => 'Všechny kontakty',
		'contact_more_url' => '/kontakty/',

		// Nejbližší termíny (terminy.json): „datum|popisek|odkaz|doplněk|do“.
		'dates'            => implode(
			"\n",
			array(
				'2026-12-15|Vánoční dílny|/vanocni-dilny-2026/|úterý, 16.00–19.00',
				'2026-12-23|Vánoční prázdniny|/skolni-rok/#organizace||2027-01-03',
				'2027-01-14|Pololetní třídní schůzky|/skolni-rok/#tridni-schuzky|čtvrtek, I.–V. třídy',
				'2027-01-29|Pololetní prázdniny|/skolni-rok/#organizace|pátek',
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
 * Klíče kontaktních údajů, které lze vložit do textu zkratkou [skola pole="…"]
 * a použít v „Rychlém kontaktu“.
 *
 * @return string[]
 */
function podbelohorska_contact_keys() {
	return array(
		'full_name', 'address_short', 'address_street', 'address_city',
		'email', 'phone_office', 'phone_director', 'phone_landline', 'email_office',
		'phone_deputy', 'email_deputy', 'phone_sd_head', 'email_sd_head',
		'phone_sd1', 'phone_sd2', 'phone_sd4', 'phone_sd5', 'phone_kitchen', 'email_kitchen',
		'ic', 'izo', 'datova_schranka', 'edupage_url', 'praha5_url', 'facebook_url',
	);
}

/**
 * Rozpis zvonění z Přizpůsobit (řádky „hodina|čas“).
 *
 * @return array<int,array{0:string,1:string}>
 */
function podbelohorska_bell_schedule() {
	$rows = array();
	foreach ( podbelohorska_lines( podbelohorska_mod( 'zvoneni' ) ) as $line ) {
		$parts  = array_map( 'trim', explode( '|', $line, 2 ) );
		$rows[] = array( $parts[0], isset( $parts[1] ) ? $parts[1] : '' );
	}
	return $rows;
}

/**
 * Struktura záložního hlavního menu (když v Vzhled → Menu není přiřazeno žádné menu).
 * Stejná jako navigation.json webu Eleventy; položky odkazují na stránky podle slugu.
 *
 * @return array<int,array{title:string,slug:string,children:array<string,string>}>
 */
function podbelohorska_menu_structure() {
	return array(
		array(
			'title'    => __( 'Aktuálně', 'podbelohorska' ),
			'slug'     => 'aktuality',
			'children' => array(),
		),
		array(
			'title'    => __( 'O škole', 'podbelohorska' ),
			'slug'     => 'zakladni-informace',
			'children' => array(
				'kontakty'                       => __( 'Kontakty', 'podbelohorska' ),
				'zakladni-informace'             => __( 'Základní informace', 'podbelohorska' ),
				'gdpr'                           => __( 'GDPR', 'podbelohorska' ),
				'stiznosti'                      => __( 'Stížnosti', 'podbelohorska' ),
				'povinne-zverejnovane-informace' => __( 'Povinně zveřejňované informace', 'podbelohorska' ),
			),
		),
		array(
			'title'    => __( 'Zaměstnanci', 'podbelohorska' ),
			'slug'     => 'vedeni-skoly',
			'children' => array(
				'vedeni-skoly'     => __( 'Vedení školy', 'podbelohorska' ),
				'pedagogicky-sbor' => __( 'Pedagogický sbor', 'podbelohorska' ),
			),
		),
		array(
			'title'    => __( 'Info pro rodiče', 'podbelohorska' ),
			'slug'     => 'skolni-rok',
			'children' => array(
				'skolni-rok'   => __( 'Školní rok', 'podbelohorska' ),
				'druzina'      => __( 'Školní družina', 'podbelohorska' ),
				'krouzky'      => __( 'Zájmové kroužky', 'podbelohorska' ),
				'jidelna'      => __( 'Školní jídelna', 'podbelohorska' ),
				'caste-dotazy' => __( 'Časté dotazy', 'podbelohorska' ),
			),
		),
		array(
			'title'    => __( 'Dokumenty ke stažení', 'podbelohorska' ),
			'slug'     => 'dokumenty',
			'children' => array(),
		),
		array(
			'title'    => __( 'Fotogalerie', 'podbelohorska' ),
			'slug'     => 'fotogalerie',
			'children' => array(),
		),
	);
}

/**
 * Záložní menu patičky (navigation.json → footer).
 *
 * @return array<int,array{0:string,1:string}> array( slug, popisek )
 */
function podbelohorska_footer_menu_structure() {
	return array(
		array( 'aktuality', __( 'Aktuálně', 'podbelohorska' ) ),
		array( 'zakladni-informace', __( 'O škole', 'podbelohorska' ) ),
		array( 'kontakty', __( 'Kontakty', 'podbelohorska' ) ),
		array( 'vedeni-skoly', __( 'Zaměstnanci', 'podbelohorska' ) ),
		array( 'skolni-rok', __( 'Info pro rodiče', 'podbelohorska' ) ),
		array( 'dokumenty', __( 'Dokumenty ke stažení', 'podbelohorska' ) ),
		array( 'fotogalerie', __( 'Fotogalerie', 'podbelohorska' ) ),
		array( 'gdpr', __( 'GDPR', 'podbelohorska' ) ),
		array( 'povinne-zverejnovane-informace', __( 'Povinně zveřejňované informace', 'podbelohorska' ) ),
		array( 'prohlaseni-o-pristupnosti', __( 'Prohlášení o přístupnosti', 'podbelohorska' ) ),
	);
}

/**
 * Přesměrování starých adres webu (PHP) – stejné jako cms-static/src/_redirects.
 * Cíl = slug stránky (prázdný = úvodní stránka).
 *
 * @return array<string,string> stará cesta => slug
 */
function podbelohorska_legacy_redirects() {
	return array(
		'index.php'              => '',
		'kontakty.php'           => 'kontakty',
		'zakladni-informace.php' => 'zakladni-informace',
		'gdpr.php'               => 'gdpr',
		'stiznosti.php'          => 'stiznosti',
		'vedeni-skoly.php'       => 'vedeni-skoly',
		'pedagogicky-sbor.php'   => 'pedagogicky-sbor',
		'skolni-rok.php'         => 'skolni-rok',
		'druzina.php'            => 'druzina',
		'krouzky.php'            => 'krouzky',
		'jidelna.php'            => 'jidelna',
		'caste-dotazy.php'       => 'caste-dotazy',
		'ke-stazeni.php'         => 'dokumenty',
		'galerie.php'            => 'fotogalerie',
	);
}
