<?php
/**
 * Pomocné funkce pro šablony.
 *
 * Značkování odpovídá šablonám webu Eleventy (cms-static/src/_includes/*.njk),
 * aby styl assets/style.css platil beze změn.
 *
 * @package Podbelohorska
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* -------------------------------------------------------------------------
 * Stránky a odkazy
 * ---------------------------------------------------------------------- */

/**
 * Najde publikovanou stránku podle slugu (bez ohledu na rodiče).
 *
 * @param string $slug Slug stránky.
 * @return WP_Post|null
 */
function podbelohorska_get_page( $slug ) {
	static $cache = array();
	$slug = (string) $slug;
	if ( '' === $slug ) {
		return null;
	}
	if ( array_key_exists( $slug, $cache ) ) {
		return $cache[ $slug ];
	}
	$pages          = get_posts(
		array(
			'post_type'      => 'page',
			'name'           => $slug,
			'post_status'    => 'publish',
			'posts_per_page' => 1,
			'no_found_rows'  => true,
		)
	);
	$cache[ $slug ] = $pages ? $pages[0] : null;
	return $cache[ $slug ];
}

/**
 * Adresa stránky podle slugu; když stránka neexistuje, /slug/.
 *
 * @param string $slug Slug stránky.
 * @return string
 */
function podbelohorska_page_url( $slug ) {
	if ( 'aktuality' === $slug ) {
		return podbelohorska_news_url();
	}
	$page = podbelohorska_get_page( $slug );
	return $page ? get_permalink( $page ) : home_url( '/' . $slug . '/' );
}

/**
 * ID stránky pro příspěvky (Aktuality), jinak 0.
 *
 * @return int
 */
function podbelohorska_news_page_id() {
	return (int) get_option( 'page_for_posts' );
}

/**
 * Adresa výpisu aktualit (stránka pro příspěvky, jinak stránka/rubrika „aktuality“).
 *
 * @return string
 */
function podbelohorska_news_url() {
	$posts_page = podbelohorska_news_page_id();
	if ( $posts_page ) {
		return get_permalink( $posts_page );
	}
	$page = podbelohorska_get_page( 'aktuality' );
	if ( $page ) {
		return get_permalink( $page );
	}
	$category = get_category_by_slug( 'aktuality' );
	if ( $category ) {
		return get_category_link( $category );
	}
	return home_url( '/' );
}

/**
 * Název výpisu aktualit.
 *
 * @return string
 */
function podbelohorska_news_title() {
	$posts_page = podbelohorska_news_page_id();
	return $posts_page ? wp_strip_all_tags( get_the_title( $posts_page ) ) : __( 'Aktuality', 'podbelohorska' );
}

/**
 * Stránka „Archiv aktualit“ (starší aktuality ze starého webu).
 *
 * @return WP_Post|null
 */
function podbelohorska_archive_page() {
	return podbelohorska_get_page( 'archiv-aktualit' );
}

/**
 * Odkaz zadaný v Přizpůsobit: /cesta/ → adresa na tomto webu, #kotva a úplné URL beze změny.
 *
 * @param string $link Odkaz.
 * @return string
 */
function podbelohorska_link( $link ) {
	$link = trim( (string) $link );
	if ( '' === $link ) {
		return '';
	}
	if ( '/' === $link[0] && ( ! isset( $link[1] ) || '/' !== $link[1] ) ) {
		return home_url( $link );
	}
	return $link;
}

/**
 * ID stránky, která je právě zobrazená (stránka nebo stránka pro příspěvky).
 *
 * @return int
 */
function podbelohorska_current_page_id() {
	if ( is_page() ) {
		return (int) get_queried_object_id();
	}
	if ( is_home() ) {
		return podbelohorska_news_page_id();
	}
	return 0;
}

/**
 * Porovnání dvou adres bez ohledu na doménu a koncové lomítko.
 *
 * @param string $a Adresa.
 * @param string $b Adresa.
 * @return bool
 */
function podbelohorska_same_url( $a, $b ) {
	$norm = function ( $url ) {
		$path = wp_parse_url( (string) $url, PHP_URL_PATH );
		$path = is_string( $path ) ? $path : '';
		return untrailingslashit( $path );
	};
	if ( false !== strpos( (string) $a, '#' ) || false !== strpos( (string) $b, '#' ) ) {
		return false;
	}
	return $norm( $a ) === $norm( $b );
}

/**
 * Úprava URL pro vložení do CSS url('…') v atributu style.
 *
 * @param string $url Adresa obrázku.
 * @return string Escapovaná adresa.
 */
function podbelohorska_css_url( $url ) {
	$url = str_replace(
		array( "'", '"', '(', ')', '\\', ' ' ),
		array( '%27', '%22', '%28', '%29', '%5C', '%20' ),
		(string) $url
	);
	return esc_url( $url );
}

/**
 * Rozdělí víceřádkový text na neprázdné řádky.
 *
 * @param string $text Text.
 * @return string[]
 */
function podbelohorska_lines( $text ) {
	$lines = preg_split( '/\r\n|\r|\n/', (string) $text );
	return array_values( array_filter( array_map( 'trim', $lines ), 'strlen' ) );
}

/**
 * Telefonní číslo pro odkaz tel: („774 115 292“ → tel:+420774115292), stejně jako filtr „tel“ v Eleventy.
 *
 * @param string $phone Telefon.
 * @return string
 */
function podbelohorska_tel( $phone ) {
	$digits = preg_replace( '/[^0-9+]/', '', (string) $phone );
	if ( '' === $digits ) {
		return '';
	}
	if ( 0 === strpos( $digits, '+' ) ) {
		return 'tel:' . $digits;
	}
	if ( 0 === strpos( $digits, '00' ) ) {
		return 'tel:+' . substr( $digits, 2 );
	}
	return 'tel:+420' . $digits;
}

/**
 * Odkaz na telefon (HTML).
 *
 * @param string $phone Telefon.
 * @return string
 */
function podbelohorska_get_phone_link( $phone ) {
	return sprintf( '<a href="%1$s">%2$s</a>', esc_url( podbelohorska_tel( $phone ), array( 'tel' ) ), esc_html( $phone ) );
}

/**
 * Vypíše odkaz na telefon.
 *
 * @param string $phone Telefon.
 */
function podbelohorska_phone_link( $phone ) {
	echo podbelohorska_get_phone_link( $phone ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escapováno ve funkci.
}

/**
 * Odkaz na e-mail (HTML).
 *
 * @param string $email E-mail.
 * @return string
 */
function podbelohorska_get_email_link( $email ) {
	return sprintf( '<a href="%1$s">%2$s</a>', esc_url( 'mailto:' . $email, array( 'mailto' ) ), esc_html( $email ) );
}

/**
 * Vypíše odkaz na e-mail.
 *
 * @param string $email E-mail.
 */
function podbelohorska_email_link( $email ) {
	echo podbelohorska_get_email_link( $email ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escapováno ve funkci.
}

/* -------------------------------------------------------------------------
 * Data (pražský čas, český formát)
 * ---------------------------------------------------------------------- */

/**
 * Dnešní datum (Y-m-d) v časovém pásmu webu.
 *
 * @return string
 */
function podbelohorska_today() {
	return current_time( 'Y-m-d' );
}

/**
 * Převede datum (2026-12-15, 15. 12. 2026) na Y-m-d.
 *
 * @param string $value Datum.
 * @return string Prázdné při chybě.
 */
function podbelohorska_parse_date( $value ) {
	$value = trim( (string) $value );
	if ( preg_match( '/^(\d{4})-(\d{1,2})-(\d{1,2})/', $value, $m ) ) {
		$year  = (int) $m[1];
		$month = (int) $m[2];
		$day   = (int) $m[3];
	} elseif ( preg_match( '/^(\d{1,2})\.\s*(\d{1,2})\.\s*(\d{4})$/', $value, $m ) ) {
		$day   = (int) $m[1];
		$month = (int) $m[2];
		$year  = (int) $m[3];
	} else {
		return '';
	}
	if ( ! checkdate( $month, $day, $year ) ) {
		return '';
	}
	return sprintf( '%04d-%02d-%02d', $year, $month, $day );
}

/**
 * Datum Y-m-d ve formátu „15. 12. 2026“.
 *
 * @param string $iso Y-m-d.
 * @return string
 */
function podbelohorska_format_date( $iso ) {
	$parts = array_map( 'intval', explode( '-', (string) $iso ) );
	if ( 3 !== count( $parts ) ) {
		return '';
	}
	return $parts[2] . '. ' . $parts[1] . '. ' . $parts[0];
}

/**
 * Název měsíce ve 2. pádě.
 *
 * @param int $month 1–12.
 * @return string
 */
function podbelohorska_month_genitive( $month ) {
	$months = array( 1 => 'ledna', 'února', 'března', 'dubna', 'května', 'června', 'července', 'srpna', 'září', 'října', 'listopadu', 'prosince' );
	return isset( $months[ $month ] ) ? $months[ $month ] : '';
}

/* -------------------------------------------------------------------------
 * Logo
 * ---------------------------------------------------------------------- */

/**
 * Adresa loga (vlastní logo z Přizpůsobit, jinak /pic/logo_2026.png v kořeni webu).
 *
 * @return string
 */
function podbelohorska_logo_url() {
	$logo_id = (int) get_theme_mod( 'custom_logo' );
	if ( $logo_id ) {
		$url = wp_get_attachment_image_url( $logo_id, 'full' );
		if ( $url ) {
			return $url;
		}
	}
	return home_url( '/pic/logo_2026.png' );
}

/**
 * Alternativní text loga.
 *
 * @return string
 */
function podbelohorska_logo_alt() {
	$logo_id = (int) get_theme_mod( 'custom_logo' );
	if ( $logo_id ) {
		$alt = trim( (string) get_post_meta( $logo_id, '_wp_attachment_image_alt', true ) );
		if ( '' !== $alt ) {
			return $alt;
		}
	}
	return podbelohorska_mod( 'logo_alt' );
}

/* -------------------------------------------------------------------------
 * Hlavička podstránky
 * ---------------------------------------------------------------------- */

/**
 * Obrázek hlavičky: náhledový obrázek, jinak vlastní pole „obrazek_hlavicky“.
 *
 * @param int $post_id ID příspěvku/stránky.
 * @return string
 */
function podbelohorska_page_image_url( $post_id ) {
	$post_id = (int) $post_id;
	if ( ! $post_id ) {
		return '';
	}
	if ( has_post_thumbnail( $post_id ) ) {
		$url = get_the_post_thumbnail_url( $post_id, 'full' );
		if ( $url ) {
			return $url;
		}
	}
	$meta = get_post_meta( $post_id, 'obrazek_hlavicky', true );
	return is_string( $meta ) ? trim( $meta ) : '';
}

/**
 * Drobečková navigace.
 *
 * @param array $crumbs Pole položek array( 'label' => …, 'url' => … ); poslední bez URL = aktuální.
 */
function podbelohorska_breadcrumb( $crumbs ) {
	if ( empty( $crumbs ) ) {
		return;
	}
	echo '<ol class="breadcrumb">';
	foreach ( $crumbs as $crumb ) {
		$label = wp_strip_all_tags( (string) $crumb['label'] );
		if ( ! empty( $crumb['url'] ) ) {
			printf( '<li><a href="%1$s">%2$s</a></li>', esc_url( $crumb['url'] ), esc_html( $label ) );
		} else {
			printf( '<li aria-current="page">%s</li>', esc_html( $label ) );
		}
	}
	echo '</ol>';
}

/**
 * První položka drobečkové navigace.
 *
 * @return array
 */
function podbelohorska_home_crumb() {
	return array(
		'label' => __( 'Úvod', 'podbelohorska' ),
		'url'   => home_url( '/' ),
	);
}

/**
 * Vypíše hlavičku podstránky (.page-head) – jako page.njk.
 *
 * @param string $title  Nadpis.
 * @param string $lead   Perex (prostý text).
 * @param string $image  URL obrázku pro --page-img (prázdné = výchozí z CSS).
 * @param array  $crumbs Drobečková navigace.
 */
function podbelohorska_page_head( $title, $lead = '', $image = '', $crumbs = array() ) {
	$style = '';
	if ( '' !== $image ) {
		$style = "--page-img: url('" . podbelohorska_css_url( $image ) . "')";
	}
	$title = wp_strip_all_tags( (string) $title );
	$lead  = trim( wp_strip_all_tags( (string) $lead ) );
	?>
	<section class="page-head"<?php echo $style ? ' style="' . esc_attr( $style ) . '"' : ''; ?>>
		<div class="container">
			<?php podbelohorska_breadcrumb( $crumbs ); ?>
			<h1><?php echo esc_html( $title ); ?></h1>
			<?php if ( '' !== $lead ) : ?>
				<p class="lead"><?php echo esc_html( $lead ); ?></p>
			<?php endif; ?>
		</div>
	</section>
	<?php
}

/* -------------------------------------------------------------------------
 * Menu: struktura pro záložní menu, drobečkovou navigaci a boční podmenu
 * ---------------------------------------------------------------------- */

/**
 * Položky menu v daném umístění jako dvouúrovňový strom.
 *
 * Každá položka: array( 'title', 'url', 'object_id' (stránka/příspěvek, jinak 0), 'children' ).
 * Když umístění nemá přiřazené menu, vrátí záložní strukturu (stejnou jako navigation.json).
 *
 * @param string $location Umístění menu (primary, footer).
 * @return array
 */
function podbelohorska_menu_tree( $location = 'primary' ) {
	static $cache = array();
	if ( isset( $cache[ $location ] ) ) {
		return $cache[ $location ];
	}

	$tree      = array();
	$locations = get_nav_menu_locations();
	$items     = ! empty( $locations[ $location ] ) ? wp_get_nav_menu_items( $locations[ $location ] ) : false;

	if ( is_array( $items ) && $items ) {
		$top = array();
		foreach ( $items as $item ) {
			$entry = array(
				'title'     => wp_strip_all_tags( (string) $item->title ),
				'url'       => (string) $item->url,
				'object_id' => 'post_type' === $item->type ? (int) $item->object_id : 0,
				'children'  => array(),
			);
			$parent = (int) $item->menu_item_parent;
			if ( 0 === $parent ) {
				$top[ (int) $item->ID ] = $entry;
			} elseif ( isset( $top[ $parent ] ) ) {
				$top[ $parent ]['children'][] = $entry;
			}
		}
		$tree = array_values( $top );
	} elseif ( 'primary' === $location ) {
		foreach ( podbelohorska_menu_structure() as $item ) {
			$entry = podbelohorska_fallback_entry( $item['slug'], $item['title'] );
			foreach ( $item['children'] as $slug => $title ) {
				$entry['children'][] = podbelohorska_fallback_entry( $slug, $title );
			}
			$tree[] = $entry;
		}
	} else {
		foreach ( podbelohorska_footer_menu_structure() as $item ) {
			$tree[] = podbelohorska_fallback_entry( $item[0], $item[1] );
		}
	}

	$cache[ $location ] = $tree;
	return $tree;
}

/**
 * Položka záložního menu podle slugu stránky.
 *
 * @param string $slug  Slug stránky.
 * @param string $title Popisek.
 * @return array
 */
function podbelohorska_fallback_entry( $slug, $title ) {
	$page      = podbelohorska_get_page( $slug );
	$object_id = $page ? (int) $page->ID : 0;
	if ( 'aktuality' === $slug && podbelohorska_news_page_id() ) {
		$object_id = podbelohorska_news_page_id();
	}
	return array(
		'title'     => $title,
		'url'       => podbelohorska_page_url( $slug ),
		'object_id' => $object_id,
		'children'  => array(),
	);
}

/**
 * Je položka menu aktuální stránkou?
 *
 * @param array $item    Položka stromu menu.
 * @param int   $page_id ID zobrazené stránky.
 * @return bool
 */
function podbelohorska_menu_item_is( $item, $page_id ) {
	if ( ! $page_id ) {
		return false;
	}
	if ( $item['object_id'] ) {
		return (int) $item['object_id'] === (int) $page_id;
	}
	return podbelohorska_same_url( $item['url'], get_permalink( $page_id ) );
}

/**
 * Sekce hlavního menu, do které stránka patří (položka, jejíž podmenu stránku obsahuje) –
 * obdoba filtru navSection v Eleventy. Funguje i po přejmenování nebo přesunu položek menu.
 *
 * @param int $page_id ID stránky.
 * @return array|null Položka stromu menu.
 */
function podbelohorska_nav_section( $page_id ) {
	foreach ( podbelohorska_menu_tree( 'primary' ) as $item ) {
		foreach ( $item['children'] as $child ) {
			if ( podbelohorska_menu_item_is( $child, $page_id ) ) {
				return $item;
			}
		}
	}
	return null;
}

/**
 * Vypíše boční podmenu sekce (.subnav) – jako page.njk.
 *
 * @param array $section Položka stromu menu s podpoložkami.
 * @param int   $page_id ID zobrazené stránky.
 */
function podbelohorska_section_subnav( $section, $page_id ) {
	?>
	<nav class="subnav" aria-label="<?php echo esc_attr( $section['title'] ); ?>">
		<h2 class="subnav-title"><?php echo esc_html( $section['title'] ); ?></h2>
		<ul>
			<?php foreach ( $section['children'] as $child ) : ?>
				<li><a href="<?php echo esc_url( $child['url'] ); ?>"<?php echo podbelohorska_menu_item_is( $child, $page_id ) ? ' aria-current="page"' : ''; ?>><?php echo esc_html( $child['title'] ); ?></a></li>
			<?php endforeach; ?>
		</ul>
	</nav>
	<?php
}

/**
 * Záložní hlavní menu se stejným značkováním jako web Eleventy (base.njk).
 *
 * @param array $args Argumenty wp_nav_menu().
 * @return string|void
 */
function podbelohorska_fallback_menu( $args = array() ) {
	$current = podbelohorska_current_page_id();
	$out     = '<ul class="menu">';

	foreach ( podbelohorska_menu_tree( 'primary' ) as $item ) {
		$is_current = podbelohorska_menu_item_is( $item, $current );
		// Aktuálně je aktivní i u článků a u archivu aktualit (adresa pod /aktuality/).
		$in_news = $item['object_id'] && $item['object_id'] === podbelohorska_news_page_id()
			&& ( is_singular( 'post' ) || is_category() || is_tag() || is_date() || ( $current && in_array( (int) $item['object_id'], array_map( 'intval', get_post_ancestors( $current ) ), true ) ) );

		if ( empty( $item['children'] ) ) {
			$out .= '<li' . ( $in_news && ! $is_current ? ' class="is-active"' : '' ) . '><a href="' . esc_url( $item['url'] ) . '"' . ( $is_current ? ' aria-current="page"' : '' ) . '>' . esc_html( $item['title'] ) . '</a></li>';
			continue;
		}

		$active = $is_current;
		$sub    = '';
		foreach ( $item['children'] as $child ) {
			$child_current = podbelohorska_menu_item_is( $child, $current );
			$active        = $active || $child_current;
			$sub          .= '<li><a href="' . esc_url( $child['url'] ) . '"' . ( $child_current ? ' aria-current="page"' : '' ) . '>' . esc_html( $child['title'] ) . '</a></li>';
		}
		$out .= '<li class="has-sub' . ( $active ? ' is-active' : '' ) . '"><a href="' . esc_url( $item['url'] ) . '">' . esc_html( $item['title'] ) . '</a><ul class="submenu">' . $sub . '</ul></li>';
	}
	$out .= '</ul>';

	if ( isset( $args['echo'] ) && ! $args['echo'] ) {
		return $out;
	}
	echo $out; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escapováno výše.
}

/**
 * Záložní menu patičky.
 *
 * @param array $args Argumenty wp_nav_menu().
 * @return string|void
 */
function podbelohorska_fallback_footer_menu( $args = array() ) {
	$out = '<ul class="footer-links">';
	foreach ( podbelohorska_menu_tree( 'footer' ) as $item ) {
		$out .= '<li><a href="' . esc_url( $item['url'] ) . '">' . esc_html( $item['title'] ) . '</a></li>';
	}
	$out .= '</ul>';

	if ( isset( $args['echo'] ) && ! $args['echo'] ) {
		return $out;
	}
	echo $out; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escapováno výše.
}

/* -------------------------------------------------------------------------
 * Aktuality
 * ---------------------------------------------------------------------- */

/**
 * Datum akce článku (Y-m-d): vlastní pole „datum_iso“ (úplné datum), jinak datum publikace.
 *
 * @param int|WP_Post|null $post Příspěvek.
 * @return string
 */
function podbelohorska_post_event_date( $post = null ) {
	$post = get_post( $post );
	if ( ! $post ) {
		return '';
	}
	$iso = podbelohorska_parse_date( (string) get_post_meta( $post->ID, 'datum_iso', true ) );
	return '' !== $iso ? $iso : get_the_date( 'Y-m-d', $post );
}

/**
 * Hodnota atributu datetime: „datum_iso“ (může být i 2026-11), jinak datum publikace.
 *
 * @param WP_Post $post Příspěvek.
 * @return string
 */
function podbelohorska_post_datetime_attr( $post ) {
	$iso = trim( (string) get_post_meta( $post->ID, 'datum_iso', true ) );
	if ( preg_match( '/^\d{4}(-\d{2}){0,2}$/', $iso ) ) {
		return $iso;
	}
	return get_the_date( 'Y-m-d', $post );
}

/**
 * Datum článku jako HTML (<time>) – jako article-content.njk.
 * Vlastní pole „datum_text“ přepíše zobrazený text (např. „listopad 2026“).
 *
 * @param int|WP_Post|null $post  Příspěvek.
 * @param string           $label Jiný text (např. datum karty na úvodní stránce).
 * @return string Escapované HTML.
 */
function podbelohorska_post_date_html( $post = null, $label = '' ) {
	$post = get_post( $post );
	if ( ! $post ) {
		return '';
	}
	if ( '' === $label ) {
		$label = trim( (string) get_post_meta( $post->ID, 'datum_text', true ) );
	}
	if ( '' === $label ) {
		$label = podbelohorska_format_date( podbelohorska_post_event_date( $post ) );
	}
	return sprintf(
		'<time datetime="%1$s">%2$s</time>',
		esc_attr( podbelohorska_post_datetime_attr( $post ) ),
		esc_html( $label )
	);
}

/**
 * Školní rok podle data publikace (září–srpen, jako v Eleventy).
 *
 * @param int|WP_Post|null $post Příspěvek.
 * @return string Např. „2026/2027“.
 */
function podbelohorska_school_year( $post = null ) {
	$year  = (int) get_the_date( 'Y', $post );
	$month = (int) get_the_date( 'n', $post );
	$start = $month >= 9 ? $year : $year - 1;
	return $start . '/' . ( $start + 1 );
}

/**
 * HTML id pro nadpis školního roku.
 *
 * @param string $school_year Např. „2026/2027“.
 * @return string
 */
function podbelohorska_school_year_id( $school_year ) {
	return 'rok-' . str_replace( '/', '-', $school_year );
}

/**
 * Školní roky všech publikovaných článků (nejnovější první).
 *
 * @return string[]
 */
function podbelohorska_news_years() {
	static $years = null;
	if ( null !== $years ) {
		return $years;
	}
	$years = array();
	$ids   = get_posts(
		array(
			'post_type'        => 'post',
			'post_status'      => 'publish',
			'posts_per_page'   => -1,
			'fields'           => 'ids',
			'orderby'          => 'date',
			'order'            => 'DESC',
			'no_found_rows'    => true,
			'suppress_filters' => false,
		)
	);
	foreach ( $ids as $id ) {
		$years[ podbelohorska_school_year( $id ) ] = true;
	}
	$years = array_keys( $years );
	return $years;
}

/**
 * Roky v archivu aktualit: nadpisy <h3 id="…"> ze stránky „Archiv aktualit“.
 *
 * @return array<int,array{id:string,title:string}>
 */
function podbelohorska_archive_years() {
	$page = podbelohorska_archive_page();
	if ( ! $page ) {
		return array();
	}
	$years = array();
	if ( preg_match_all( '#<h3[^>]*\sid="([^"]+)"[^>]*>(.*?)</h3>#s', $page->post_content, $matches, PREG_SET_ORDER ) ) {
		foreach ( $matches as $match ) {
			$title = trim( wp_strip_all_tags( $match[2] ) );
			if ( 0 !== strpos( $match[1], 'rok-' ) ) {
				continue;
			}
			$years[] = array(
				'id'    => $match[1],
				'title' => trim( str_replace( 'Školní rok ', '', $title ) ),
			);
		}
	}
	return $years;
}

/**
 * Boční podmenu aktualit „Školní roky“ – jako aktuality-subnav.njk.
 */
function podbelohorska_news_subnav() {
	$label        = __( 'Školní roky', 'podbelohorska' );
	$news_base    = is_home() ? '' : podbelohorska_news_url();
	$archive      = podbelohorska_archive_page();
	$on_archive   = $archive && is_page( $archive->ID );
	$archive_url  = $archive ? get_permalink( $archive ) : '';
	$archive_base = $on_archive ? '' : $archive_url;
	?>
	<nav class="subnav" aria-label="<?php echo esc_attr( $label ); ?>">
		<h2 class="subnav-title"><?php echo esc_html( $label ); ?></h2>
		<ul>
			<?php foreach ( podbelohorska_news_years() as $year ) : ?>
				<li><a href="<?php echo esc_url( $news_base . '#' . podbelohorska_school_year_id( $year ) ); ?>"><?php echo esc_html( $year ); ?></a></li>
			<?php endforeach; ?>
			<?php if ( $archive ) : ?>
				<?php $podbelohorska_archive_years = podbelohorska_archive_years(); ?>
				<li><a href="<?php echo esc_url( $archive_url ); ?>"<?php echo $on_archive ? ' aria-current="page"' : ''; ?>><?php esc_html_e( 'Starší aktuality', 'podbelohorska' ); ?></a>
					<?php if ( $podbelohorska_archive_years ) : ?>
					<ul>
						<?php foreach ( $podbelohorska_archive_years as $podbelohorska_year ) : ?>
							<li><a href="<?php echo esc_url( $archive_base . '#' . $podbelohorska_year['id'] ); ?>"><?php echo esc_html( $podbelohorska_year['title'] ); ?></a></li>
						<?php endforeach; ?>
					</ul>
					<?php endif; ?>
				</li>
			<?php endif; ?>
		</ul>
	</nav>
	<?php
}

/**
 * Zástupná fotka karty aktuality (ph-a … ph-e) podle slugu článku – stejný výpočet jako filtr
 * phFor v Eleventy, takže se po přidání nového článku u starších nemění.
 *
 * @param string $slug Slug článku.
 * @return string
 */
function podbelohorska_placeholder_class( $slug ) {
	$h     = 0;
	$chars = preg_split( '//u', rawurldecode( (string) $slug ), -1, PREG_SPLIT_NO_EMPTY );
	foreach ( (array) $chars as $char ) {
		$code = function_exists( 'mb_ord' ) ? mb_ord( $char, 'UTF-8' ) : ord( $char );
		$h    = ( $h * 31 + (int) $code ) & 0xFFFFFFFF;
	}
	$letters = 'abcde';
	return 'ph-' . $letters[ $h % 5 ];
}

/**
 * Text karty aktuality: stručný výpis (perex), jinak prvních ~200 znaků textu článku.
 *
 * @param WP_Post $post   Příspěvek.
 * @param int     $length Délka.
 * @return string Prostý text.
 */
function podbelohorska_card_text( $post, $length = 200 ) {
	if ( has_excerpt( $post ) ) {
		return trim( wp_strip_all_tags( get_the_excerpt( $post ) ) );
	}
	$text = html_entity_decode( wp_strip_all_tags( strip_shortcodes( excerpt_remove_blocks( $post->post_content ) ) ), ENT_QUOTES, 'UTF-8' );
	$text = trim( preg_replace( '/\s+/u', ' ', $text ) );
	if ( function_exists( 'mb_strlen' ) ) {
		if ( mb_strlen( $text ) <= $length ) {
			return $text;
		}
		$cut = mb_substr( $text, 0, $length + 1 );
		$end = mb_strrpos( $cut, ' ' );
		return rtrim( mb_substr( $cut, 0, false !== $end ? $end : $length ) ) . '…';
	}
	return wp_trim_words( $text, 30, '…' );
}

/* -------------------------------------------------------------------------
 * Úvodní stránka
 * ---------------------------------------------------------------------- */

/**
 * Nejbližší termíny z Přizpůsobit (řádky „datum|popisek|odkaz|doplněk|do“), seřazené podle data.
 * Proběhlé se vynechají – rozhoduje „do“, jinak datum (stejně jako filtr upcoming v Eleventy).
 *
 * @return array
 */
function podbelohorska_upcoming_dates() {
	$today = podbelohorska_today();
	$items = array();
	foreach ( podbelohorska_lines( podbelohorska_mod( 'dates' ) ) as $line ) {
		if ( 0 === strpos( $line, '#' ) ) {
			continue;
		}
		$parts = array_map( 'trim', explode( '|', $line ) );
		$date  = podbelohorska_parse_date( $parts[0] );
		$until = isset( $parts[4] ) ? podbelohorska_parse_date( $parts[4] ) : '';
		if ( '' === $date || ( '' !== $until ? $until : $date ) < $today ) {
			continue;
		}
		$items[] = array(
			'date'  => $date,
			'label' => isset( $parts[1] ) ? $parts[1] : '',
			'link'  => isset( $parts[2] ) ? $parts[2] : '',
			'meta'  => isset( $parts[3] ) ? $parts[3] : '',
			'until' => $until,
		);
	}
	usort(
		$items,
		function ( $a, $b ) {
			return strcmp( $a['date'], $b['date'] );
		}
	);
	return $items;
}

/**
 * Dlaždice pod úvodním pruhem (řádky „název|odkaz|obrázek“).
 *
 * @return array<int,array{title:string,url:string,image:string}>
 */
function podbelohorska_tiles() {
	$tiles = array();
	foreach ( podbelohorska_lines( podbelohorska_mod( 'tiles' ) ) as $line ) {
		$parts   = array_map( 'trim', explode( '|', $line ) );
		$tiles[] = array(
			'title' => $parts[0],
			'url'   => isset( $parts[1] ) ? $parts[1] : '',
			'image' => isset( $parts[2] ) ? $parts[2] : '',
		);
	}
	return $tiles;
}

/**
 * Rychlý kontakt (řádky „role|klíč nebo číslo“).
 *
 * @return array<int,array{role:string,phone:string}>
 */
function podbelohorska_quick_contacts() {
	$out = array();
	foreach ( podbelohorska_lines( podbelohorska_mod( 'quick_contacts' ) ) as $line ) {
		$parts = array_map( 'trim', explode( '|', $line, 2 ) );
		$value = isset( $parts[1] ) ? $parts[1] : '';
		if ( in_array( $value, podbelohorska_contact_keys(), true ) ) {
			$value = podbelohorska_mod( $value );
		}
		if ( '' === $value ) {
			continue;
		}
		$out[] = array(
			'role'  => $parts[0],
			'phone' => $value,
		);
	}
	return $out;
}
