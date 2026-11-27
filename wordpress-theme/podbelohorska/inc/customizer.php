<?php
/**
 * Nastavení v Vzhled → Přizpůsobit.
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
 * Registrace sekcí a nastavení.
 *
 * @param WP_Customize_Manager $wp_customize Správce Přizpůsobit.
 */
function podbelohorska_customize_register( $wp_customize ) {
	$defaults = podbelohorska_defaults();

	$wp_customize->add_section(
		'podbelohorska_contact',
		array(
			'title'       => __( 'Kontaktní údaje školy', 'podbelohorska' ),
			'description' => __( 'Zobrazují se v hlavičce, v patičce a v pruhu „Rychlý kontakt“ na úvodní stránce. V textu stránek je lze vložit zkratkou, např. [skola pole="ic"].', 'podbelohorska' ),
			'priority'    => 30,
		)
	);
	$wp_customize->add_section(
		'podbelohorska_front',
		array(
			'title'    => __( 'Úvodní stránka', 'podbelohorska' ),
			'priority' => 31,
		)
	);

	$dates_help = __( 'Jeden termín na řádek ve tvaru: datum|popisek|odkaz|doplněk. Datum 2026-12-15 nebo 15. 12. 2026, odkaz a doplněk jsou nepovinné (odkaz /cesta/ vede na tento web; bez doplňku se vypíše den v týdnu). Proběhlé termíny se automaticky skryjí, zobrazí se nejbližší 4.', 'podbelohorska' );

	// klíč => array( sekce, popisek, typ, sanitizace, nápověda ).
	$fields = array(
		'address_short'    => array( 'podbelohorska_contact', __( 'Adresa v hlavičce', 'podbelohorska' ), 'text', 'sanitize_text_field', '' ),
		'address_street'   => array( 'podbelohorska_contact', __( 'Ulice a číslo', 'podbelohorska' ), 'text', 'sanitize_text_field', '' ),
		'address_city'     => array( 'podbelohorska_contact', __( 'PSČ a město', 'podbelohorska' ), 'text', 'sanitize_text_field', '' ),
		'phone_office'     => array( 'podbelohorska_contact', __( 'Telefon – kancelář', 'podbelohorska' ), 'text', 'sanitize_text_field', '' ),
		'phone_director'   => array( 'podbelohorska_contact', __( 'Telefon – ředitel', 'podbelohorska' ), 'text', 'sanitize_text_field', '' ),
		'phone_sd'         => array( 'podbelohorska_contact', __( 'Telefon – vedoucí ŠD', 'podbelohorska' ), 'text', 'sanitize_text_field', '' ),
		'email'            => array( 'podbelohorska_contact', __( 'E-mail', 'podbelohorska' ), 'email', 'sanitize_email', '' ),
		'ic'               => array( 'podbelohorska_contact', __( 'IČ', 'podbelohorska' ), 'text', 'sanitize_text_field', '' ),
		'izo'              => array( 'podbelohorska_contact', __( 'IZO', 'podbelohorska' ), 'text', 'sanitize_text_field', '' ),
		'datova_schranka'  => array( 'podbelohorska_contact', __( 'Datová schránka', 'podbelohorska' ), 'text', 'sanitize_text_field', '' ),
		'edupage_url'      => array( 'podbelohorska_contact', __( 'Odkaz na EduPage', 'podbelohorska' ), 'url', 'esc_url_raw', '' ),
		'facebook_url'     => array( 'podbelohorska_contact', __( 'Odkaz na Facebook', 'podbelohorska' ), 'url', 'esc_url_raw', '' ),
		'praha5_url'       => array( 'podbelohorska_contact', __( 'Odkaz na MČ Praha 5', 'podbelohorska' ), 'url', 'esc_url_raw', '' ),

		'hero_title'       => array( 'podbelohorska_front', __( 'Úvodní nadpis', 'podbelohorska' ), 'text', 'sanitize_text_field', '' ),
		'hero_text'        => array( 'podbelohorska_front', __( 'Úvodní text', 'podbelohorska' ), 'textarea', 'sanitize_text_field', '' ),
		'hero_button_text' => array( 'podbelohorska_front', __( 'Text tlačítka', 'podbelohorska' ), 'text', 'sanitize_text_field', __( 'Prázdné = tlačítko se nezobrazí.', 'podbelohorska' ) ),
		'hero_button_url'  => array( 'podbelohorska_front', __( 'Odkaz tlačítka', 'podbelohorska' ), 'text', 'podbelohorska_sanitize_link', __( 'Úplná adresa, cesta /…/ nebo kotva #o-skole.', 'podbelohorska' ) ),
		'hero_image'       => array( 'podbelohorska_front', __( 'Úvodní obrázek', 'podbelohorska' ), 'image', 'esc_url_raw', __( 'Prázdné = výchozí ilustrační fotografie.', 'podbelohorska' ) ),
		'about_points'     => array( 'podbelohorska_front', __( 'O škole – body seznamu', 'podbelohorska' ), 'textarea', 'podbelohorska_sanitize_textarea', __( 'Jeden bod na řádek. Text odstavce se bere z prvního odstavce stránky „Základní informace“.', 'podbelohorska' ) ),
		'dates'            => array( 'podbelohorska_front', __( 'Nejbližší termíny', 'podbelohorska' ), 'textarea', 'podbelohorska_sanitize_textarea', $dates_help ),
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
