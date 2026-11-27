<?php
/**
 * Nastavení v Vzhled → Přizpůsobit.
 *
 * Sekce odpovídají nastavení v administraci Decap CMS:
 * „Kontakty a údaje školy“ (site.json), „Úvodní stránka – texty“ (home.json)
 * a „Nejbližší termíny“ (terminy.json).
 *
 * @package Podbelohorska
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Sanitizace víceřádkového textu (zachová zalomení řádků).
 *
 * @param string $value Hodnota.
 * @return string
 */
function podbelohorska_sanitize_textarea( $value ) {
	return sanitize_textarea_field( (string) $value );
}

/**
 * Sanitizace odkazu: úplné URL, cesta /…/ nebo #kotva.
 *
 * @param string $value Hodnota.
 * @return string
 */
function podbelohorska_sanitize_link( $value ) {
	$value = trim( (string) $value );
	if ( '' === $value ) {
		return '';
	}
	if ( '#' === $value[0] ) {
		return '#' . sanitize_title( substr( $value, 1 ) );
	}
	return esc_url_raw( $value );
}

/**
 * Sanitizace krátkého HTML (řádek pod patičkou): jen odkazy a zvýraznění.
 *
 * @param string $value Hodnota.
 * @return string
 */
function podbelohorska_sanitize_inline_html( $value ) {
	return wp_kses(
		(string) $value,
		array(
			'a'      => array(
				'href'   => true,
				'target' => true,
				'rel'    => true,
			),
			'strong' => array(),
			'em'     => array(),
			'br'     => array(),
		)
	);
}

/**
 * Registrace sekcí a nastavení.
 *
 * @param WP_Customize_Manager $wp_customize Správce Přizpůsobit.
 */
function podbelohorska_customize_register( $wp_customize ) {
	$defaults = podbelohorska_defaults();

	$wp_customize->add_section(
		'podbelohorska_contact',
		array(
			'title'       => __( 'Kontakty a údaje školy', 'podbelohorska' ),
			'description' => __( 'Zobrazují se v hlavičce, v patičce a v pruhu „Rychlý kontakt“ na úvodní stránce. Do textu stránek je lze vložit zkratkou, např. [skola pole="ic"], [skola pole="phone_office" odkaz="1"] nebo [skola_zvoneni].', 'podbelohorska' ),
			'priority'    => 30,
		)
	);
	$wp_customize->add_section(
		'podbelohorska_front',
		array(
			'title'    => __( 'Úvodní stránka – texty', 'podbelohorska' ),
			'priority' => 31,
		)
	);
	$wp_customize->add_section(
		'podbelohorska_dates',
		array(
			'title'       => __( 'Nejbližší termíny', 'podbelohorska' ),
			'description' => __( 'Termíny na úvodní stránce. Proběhlé termíny se skryjí automaticky (rozhoduje datum „do“, jinak datum termínu).', 'podbelohorska' ),
			'priority'    => 32,
		)
	);

	$c = 'podbelohorska_contact';
	$f = 'podbelohorska_front';
	$t = 'sanitize_text_field';
	$u = 'esc_url_raw';
	$l = 'podbelohorska_sanitize_link';
	$m = 'podbelohorska_sanitize_textarea';

	// klíč => array( sekce, popisek, typ, sanitizace, nápověda ).
	$fields = array(
		'full_name'        => array( $c, __( 'Úplný název školy', 'podbelohorska' ), 'text', $t, '' ),
		'address_short'    => array( $c, __( 'Adresa v hlavičce', 'podbelohorska' ), 'text', $t, '' ),
		'address_street'   => array( $c, __( 'Ulice a číslo', 'podbelohorska' ), 'text', $t, '' ),
		'address_city'     => array( $c, __( 'PSČ a město', 'podbelohorska' ), 'text', $t, '' ),
		'email'            => array( $c, __( 'E-mail školy (ředitelna)', 'podbelohorska' ), 'email', 'sanitize_email', '' ),
		'phone_office'     => array( $c, __( 'Telefon – kancelář', 'podbelohorska' ), 'text', $t, '' ),
		'phone_director'   => array( $c, __( 'Telefon – ředitel', 'podbelohorska' ), 'text', $t, '' ),
		'phone_landline'   => array( $c, __( 'Telefon – pevná linka', 'podbelohorska' ), 'text', $t, '' ),
		'email_office'     => array( $c, __( 'E-mail – hospodářka', 'podbelohorska' ), 'email', 'sanitize_email', '' ),
		'phone_deputy'     => array( $c, __( 'Telefon – zástupkyně ředitele', 'podbelohorska' ), 'text', $t, '' ),
		'email_deputy'     => array( $c, __( 'E-mail – zástupkyně ředitele', 'podbelohorska' ), 'email', 'sanitize_email', '' ),
		'phone_sd_head'    => array( $c, __( 'Telefon – vedoucí ŠD', 'podbelohorska' ), 'text', $t, '' ),
		'email_sd_head'    => array( $c, __( 'E-mail – vedoucí ŠD', 'podbelohorska' ), 'email', 'sanitize_email', '' ),
		'phone_sd1'        => array( $c, __( 'Telefon – ŠD 1. oddělení', 'podbelohorska' ), 'text', $t, '' ),
		'phone_sd2'        => array( $c, __( 'Telefon – ŠD 2. oddělení', 'podbelohorska' ), 'text', $t, '' ),
		'phone_sd4'        => array( $c, __( 'Telefon – ŠD 4. oddělení', 'podbelohorska' ), 'text', $t, '' ),
		'phone_sd5'        => array( $c, __( 'Telefon – ŠD 5. oddělení', 'podbelohorska' ), 'text', $t, '' ),
		'phone_kitchen'    => array( $c, __( 'Telefon – školní jídelna', 'podbelohorska' ), 'text', $t, '' ),
		'email_kitchen'    => array( $c, __( 'E-mail – školní jídelna', 'podbelohorska' ), 'email', 'sanitize_email', '' ),
		'ic'               => array( $c, __( 'IČ', 'podbelohorska' ), 'text', $t, '' ),
		'izo'              => array( $c, __( 'IZO', 'podbelohorska' ), 'text', $t, '' ),
		'datova_schranka'  => array( $c, __( 'Datová schránka', 'podbelohorska' ), 'text', $t, '' ),
		'edupage_url'      => array( $c, __( 'Odkaz na EduPage', 'podbelohorska' ), 'url', $u, '' ),
		'praha5_url'       => array( $c, __( 'Odkaz na MČ Praha 5', 'podbelohorska' ), 'url', $u, '' ),
		'facebook_url'     => array( $c, __( 'Odkaz na Facebook', 'podbelohorska' ), 'url', $u, '' ),
		'logo_alt'         => array( $c, __( 'Popis loga (alternativní text)', 'podbelohorska' ), 'text', $t, __( 'Použije se, pokud vlastní logo nemá vyplněný alternativní text.', 'podbelohorska' ) ),
		'quick_contacts'   => array( $c, __( 'Rychlý kontakt (úvodní stránka)', 'podbelohorska' ), 'textarea', $m, __( 'Jeden řádek = role|telefon. Místo čísla lze zadat klíč údaje výše (phone_office, phone_director, phone_sd_head …) – číslo se pak bere odtud. E-mail školy se připojí vždy.', 'podbelohorska' ) ),
		'zvoneni'          => array( $c, __( 'Zvonění', 'podbelohorska' ), 'textarea', $m, __( 'Jeden řádek = hodina|čas, např. 1. hodina|8:00–8:45. Zobrazuje se v patičce; do stránky ho vložíte zkratkou [skola_zvoneni] (řádky tabulky) nebo [skola_zvoneni format="seznam"].', 'podbelohorska' ) ),
		'footer_note'      => array( $c, __( 'Řádek pod patičkou', 'podbelohorska' ), 'textarea', 'podbelohorska_sanitize_inline_html', __( 'Povolené jsou odkazy <a>, <strong> a <em>.', 'podbelohorska' ) ),

		'home_title'       => array( $f, __( 'Titulek úvodní stránky (záložka prohlížeče)', 'podbelohorska' ), 'text', $t, '' ),
		'home_description' => array( $f, __( 'Popis úvodní stránky (pro vyhledávače)', 'podbelohorska' ), 'textarea', $t, '' ),
		'hero_title'       => array( $f, __( 'Úvodní nadpis', 'podbelohorska' ), 'text', $t, '' ),
		'hero_text'        => array( $f, __( 'Úvodní text', 'podbelohorska' ), 'textarea', $t, '' ),
		'hero_button_text' => array( $f, __( 'Text tlačítka', 'podbelohorska' ), 'text', $t, __( 'Prázdné = tlačítko se nezobrazí.', 'podbelohorska' ) ),
		'hero_button_url'  => array( $f, __( 'Odkaz tlačítka', 'podbelohorska' ), 'text', $l, __( 'Úplná adresa, cesta /…/ nebo kotva #o-skole.', 'podbelohorska' ) ),
		'hero_image'       => array( $f, __( 'Úvodní obrázek', 'podbelohorska' ), 'image', $u, __( 'Prázdné = výchozí ilustrační fotografie.', 'podbelohorska' ) ),
		'tiles'            => array( $f, __( 'Dlaždice pod úvodním pruhem', 'podbelohorska' ), 'textarea', $m, __( 'Jeden řádek = název|odkaz|obrázek (obrázek nepovinný, jinak ilustrační fotografie).', 'podbelohorska' ) ),
		'news_title'       => array( $f, __( 'Aktuality – nadpis', 'podbelohorska' ), 'text', $t, __( 'Zobrazí se 5 nejnovějších článků.', 'podbelohorska' ) ),
		'news_more'        => array( $f, __( 'Aktuality – text odkazu na všechny', 'podbelohorska' ), 'text', $t, '' ),
		'about_title'      => array( $f, __( 'O škole – nadpis', 'podbelohorska' ), 'text', $t, '' ),
		'about_text'       => array( $f, __( 'O škole – text', 'podbelohorska' ), 'textarea', $t, '' ),
		'about_points'     => array( $f, __( 'O škole – body seznamu', 'podbelohorska' ), 'textarea', $m, __( 'Jeden bod na řádek.', 'podbelohorska' ) ),
		'about_button'     => array( $f, __( 'O škole – text tlačítka', 'podbelohorska' ), 'text', $t, '' ),
		'about_url'        => array( $f, __( 'O škole – odkaz tlačítka', 'podbelohorska' ), 'text', $l, '' ),
		'dates_title'      => array( $f, __( 'Termíny – nadpis', 'podbelohorska' ), 'text', $t, '' ),
		'dates_more'       => array( $f, __( 'Termíny – text odkazu', 'podbelohorska' ), 'text', $t, '' ),
		'dates_more_url'   => array( $f, __( 'Termíny – odkaz', 'podbelohorska' ), 'text', $l, '' ),
		'dates_empty'      => array( $f, __( 'Termíny – text, když žádný nezbývá', 'podbelohorska' ), 'text', $t, '' ),
		'contact_title'    => array( $f, __( 'Rychlý kontakt – nadpis', 'podbelohorska' ), 'text', $t, '' ),
		'contact_more'     => array( $f, __( 'Rychlý kontakt – text tlačítka', 'podbelohorska' ), 'text', $t, '' ),
		'contact_more_url' => array( $f, __( 'Rychlý kontakt – odkaz tlačítka', 'podbelohorska' ), 'text', $l, '' ),

		'dates'            => array( 'podbelohorska_dates', __( 'Termíny', 'podbelohorska' ), 'textarea', $m, __( 'Jeden termín na řádek: datum|popisek|odkaz|doplněk|do. Datum 2026-12-15 nebo 15. 12. 2026. Odkaz (/cesta/ na tomto webu), doplněk (např. „úterý, 16.00–19.00“) a „do“ (poslední den vícedenního termínu, např. prázdnin) jsou nepovinné. Bez odkazu vede karta na stránku Školní rok.', 'podbelohorska' ) ),
	);

	foreach ( $fields as $key => $field ) {
		$setting_id = 'podbelohorska_' . $key;
		$wp_customize->add_setting(
			$setting_id,
			array(
				'default'           => isset( $defaults[ $key ] ) ? $defaults[ $key ] : '',
				'sanitize_callback' => $field[3],
				'transport'         => 'refresh',
				'capability'        => 'edit_theme_options',
			)
		);

		$control_args = array(
			'label'       => $field[1],
			'section'     => $field[0],
			'description' => $field[4],
		);

		if ( 'image' === $field[2] ) {
			$wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, $setting_id, $control_args ) );
		} else {
			$control_args['type'] = $field[2];
			$wp_customize->add_control( $setting_id, $control_args );
		}
	}
}
add_action( 'customize_register', 'podbelohorska_customize_register' );
