<?php
/**
 * Pomocné funkce pro šablony.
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
	$page = podbelohorska_get_page( $slug );
	return $page ? get_permalink( $page ) : home_url( '/' . $slug . '/' );
}

/**
 * Adresa výpisu aktualit (stránka pro příspěvky, jinak rubrika Aktuality).
 *
 * @return string
 */
function podbelohorska_news_url() {
	$posts_page = (int) get_option( 'page_for_posts' );
	if ( $posts_page ) {
		return get_permalink( $posts_page );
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
	$posts_page = (int) get_option( 'page_for_posts' );
	return $posts_page ? get_the_title( $posts_page ) : __( 'Aktuality', 'podbelohorska' );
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
		return (int) get_option( 'page_for_posts' );
	}
	return 0;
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
 * Telefonní číslo pro odkaz tel: (9 číslic → +420…).
 *
 * @param string $phone Telefon.
 * @return string
 */
function podbelohorska_tel( $phone ) {
	$digits = preg_replace( '/[^0-9+]/', '', (string) $phone );
	if ( '' === $digits ) {
		return '';
	}
	if ( 0 !== strpos( $digits, '+' ) ) {
		if ( 0 === strpos( $digits, '00' ) ) {
			$digits = '+' . substr( $digits, 2 );
		} elseif ( 9 === strlen( $digits ) ) {
			$digits = '+420' . $digits;
		}
	}
	return 'tel:' . $digits;
}

/**
 * Vypíše odkaz na telefon.
 *
 * @param string $phone Telefon.
 */
function podbelohorska_phone_link( $phone ) {
	printf( '<a href="%1$s">%2$s</a>', esc_url( podbelohorska_tel( $phone ), array( 'tel' ) ), esc_html( $phone ) );
}

/**
 * Vypíše odkaz na e-mail.
 *
 * @param string $email E-mail.
 */
function podbelohorska_email_link( $email ) {
	printf( '<a href="%1$s">%2$s</a>', esc_url( 'mailto:' . $email, array( 'mailto' ) ), esc_html( $email ) );
}

/* -------------------------------------------------------------------------
 * Logo
 * ---------------------------------------------------------------------- */

/**
 * Adresa loga (vlastní logo z Přizpůsobit, jinak logo školy).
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
	return 'https://www.podbelohorska.cz/pic/logo_2026.png';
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
	return __( 'Logo školy – lvíče s tužkou', 'podbelohorska' );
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
 * Vypíše hlavičku podstránky (.page-head).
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
 * Boční podmenu a karty podstránek
 * ---------------------------------------------------------------------- */

/**
 * Má sekce boční podmenu? (kořenová stránka má potomky a není stránkou pro příspěvky)
 *
 * @param int $root_id Kořenová stránka sekce.
 * @return bool
 */
function podbelohorska_has_subnav( $root_id ) {
	$root_id = (int) $root_id;
	if ( ! $root_id || (int) get_option( 'page_for_posts' ) === $root_id ) {
		return false;
	}
	$children = get_posts(
		array(
			'post_type'      => 'page',
			'post_parent'    => $root_id,
			'post_status'    => 'publish',
			'posts_per_page' => 1,
			'fields'         => 'ids',
			'no_found_rows'  => true,
		)
	);
	return ! empty( $children );
}

/**
 * Vypíše boční podmenu sekce (podstránky kořenové stránky).
 *
 * @param int $root_id Kořenová stránka sekce.
 */
function podbelohorska_subnav( $root_id ) {
	$title = wp_strip_all_tags( get_the_title( $root_id ) );
	$items = wp_list_pages(
		array(
			'child_of'    => (int) $root_id,
			'title_li'    => '',
			'echo'        => false,
			'depth'       => 2,
			'sort_column' => 'menu_order,post_title',
			'walker'      => new Podbelohorska_Walker_Subnav(),
		)
	);
	?>
	<nav class="subnav" aria-label="<?php echo esc_attr( $title ); ?>">
		<h2 class="subnav-title"><?php echo esc_html( $title ); ?></h2>
		<ul>
			<?php echo $items; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escapováno ve Podbelohorska_Walker_Subnav. ?>
		</ul>
	</nav>
	<?php
}

/**
 * Karty s odkazy na přímé podstránky (např. na stránce „O škole“).
 *
 * @param int $post_id ID stránky.
 */
function podbelohorska_child_cards( $post_id ) {
	$children = get_posts(
		array(
			'post_type'      => 'page',
			'post_parent'    => (int) $post_id,
			'post_status'    => 'publish',
			'posts_per_page' => -1,
			'orderby'        => array(
				'menu_order' => 'ASC',
				'title'      => 'ASC',
			),
			'no_found_rows'  => true,
		)
	);
	if ( ! $children ) {
		return;
	}
	echo '<div class="link-cards">';
	foreach ( $children as $child ) {
		$text = has_excerpt( $child ) ? wp_strip_all_tags( get_the_excerpt( $child ) ) : '';
		printf(
			'<a class="link-card" href="%1$s"><strong>%2$s</strong>%3$s</a>',
			esc_url( get_permalink( $child ) ),
			esc_html( wp_strip_all_tags( get_the_title( $child ) ) ),
			'' !== $text ? ' <span>' . esc_html( $text ) . '</span>' : ''
		);
	}
	echo '</div>';
}

/* -------------------------------------------------------------------------
 * Aktuality
 * ---------------------------------------------------------------------- */

/**
 * Datum článku jako HTML (<time>). Vlastní pole „datum_text“ (a „datum_iso“)
 * přepíše zobrazení – např. „listopad 2026“ nebo datum konání akce.
 *
 * @param int|WP_Post|null $post Příspěvek.
 * @return string Escapované HTML.
 */
function podbelohorska_post_date_html( $post = null ) {
	$post = get_post( $post );
	if ( ! $post ) {
		return '';
	}
	$label = trim( (string) get_post_meta( $post->ID, 'datum_text', true ) );
	$iso   = trim( (string) get_post_meta( $post->ID, 'datum_iso', true ) );
	if ( '' === $label ) {
		return sprintf(
			'<time datetime="%1$s">%2$s</time>',
			esc_attr( get_the_date( 'Y-m-d', $post ) ),
			esc_html( get_the_date( 'j. n. Y', $post ) )
		);
	}
	if ( '' !== $iso ) {
		return sprintf( '<time datetime="%1$s">%2$s</time>', esc_attr( $iso ), esc_html( $label ) );
	}
	return esc_html( $label );
}

/**
 * Školní rok článku podle data publikace (od července = nový školní rok).
 *
 * @param int|WP_Post|null $post Příspěvek.
 * @return string Např. „2026/2027“.
 */
function podbelohorska_school_year( $post = null ) {
	$year  = (int) get_the_date( 'Y', $post );
	$month = (int) get_the_date( 'n', $post );
	$start = $month >= 7 ? $year : $year - 1;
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

/* -------------------------------------------------------------------------
 * Úvodní stránka
 * ---------------------------------------------------------------------- */

/**
 * Krátký text „O škole“ z prvního odstavce stránky zakladni-informace.
 *
 * @return string Prostý text.
 */
function podbelohorska_about_text() {
	$fallback = __( 'Jsme škola I. stupně 1.-5. ročník. Do areálu školy patří zahrada se školním hřištěm, pavilon I. tříd a tělocvična, vše v pěkném klidném prostředí vilové čtvrti nad parkem Klamovka.', 'podbelohorska' );
	$page     = podbelohorska_get_page( 'zakladni-informace' );
	if ( ! $page ) {
		return $fallback;
	}
	if ( preg_match( '#<p>(.*?)</p>#s', $page->post_content, $match ) ) {
		$text = trim( preg_replace( '/\s+/u', ' ', wp_strip_all_tags( $match[1] ) ) );
		if ( '' !== $text ) {
			if ( function_exists( 'mb_strlen' ) && function_exists( 'mb_strrpos' ) && mb_strlen( $text ) > 260 ) {
				$cut = mb_substr( $text, 0, 260 );
				$end = mb_strrpos( $cut, '. ' );
				$text = false !== $end ? mb_substr( $cut, 0, $end + 1 ) : wp_trim_words( $text, 40, '…' );
			} elseif ( ! function_exists( 'mb_strrpos' ) ) {
				$text = wp_trim_words( $text, 40, '…' );
			}
			return $text;
		}
	}
	return has_excerpt( $page ) ? wp_strip_all_tags( get_the_excerpt( $page ) ) : $fallback;
}

/**
 * Převede datum (2026-12-15 nebo 15. 12. 2026) na Y-m-d.
 *
 * @param string $value Datum.
 * @return string Prázdné při chybě.
 */
function podbelohorska_parse_date( $value ) {
	$value = trim( (string) $value );
	if ( preg_match( '/^(\d{4})-(\d{1,2})-(\d{1,2})$/', $value, $m ) ) {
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
 * Nejbližší termíny z Přizpůsobit (řádky „datum|popisek|odkaz|doplněk“), proběhlé se vynechají.
 *
 * @param int $limit Počet.
 * @return array
 */
function podbelohorska_upcoming_dates( $limit = 4 ) {
	$today = current_time( 'Y-m-d' );
	$items = array();
	foreach ( podbelohorska_lines( podbelohorska_mod( 'dates' ) ) as $line ) {
		if ( 0 === strpos( $line, '#' ) ) {
			continue;
		}
		$parts = array_map( 'trim', explode( '|', $line ) );
		$date  = podbelohorska_parse_date( $parts[0] );
		if ( '' === $date || $date < $today ) {
			continue;
		}
		$items[] = array(
			'date'  => $date,
			'label' => isset( $parts[1] ) ? $parts[1] : '',
			'link'  => isset( $parts[2] ) ? $parts[2] : '',
			'meta'  => isset( $parts[3] ) ? $parts[3] : '',
		);
	}
	usort(
		$items,
		function ( $a, $b ) {
			return strcmp( $a['date'], $b['date'] );
		}
	);
	return array_slice( $items, 0, max( 1, (int) $limit ) );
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

/**
 * Název dne v týdnu.
 *
 * @param string $date Y-m-d.
 * @return string
 */
function podbelohorska_weekday( $date ) {
	$days  = array( 'neděle', 'pondělí', 'úterý', 'středa', 'čtvrtek', 'pátek', 'sobota' );
	$parts = array_map( 'intval', explode( '-', $date ) );
	if ( 3 !== count( $parts ) ) {
		return '';
	}
	$index = (int) gmdate( 'w', gmmktime( 12, 0, 0, $parts[1], $parts[2], $parts[0] ) );
	return $days[ $index ];
}

/* -------------------------------------------------------------------------
 * Záložní menu (když není přiřazeno menu)
 * ---------------------------------------------------------------------- */

/**
 * Záložní hlavní menu se stejným značkováním jako statický web.
 *
 * @param array $args Argumenty wp_nav_menu().
 * @return string|void
 */
function podbelohorska_fallback_menu( $args = array() ) {
	$current   = podbelohorska_current_page_id();
	$ancestors = $current ? array_map( 'intval', get_post_ancestors( $current ) ) : array();
	$out       = '<ul class="menu">';

	foreach ( podbelohorska_menu_structure() as $item ) {
		$page       = podbelohorska_get_page( $item['slug'] );
		$is_current = $page && (int) $page->ID === $current;

		if ( empty( $item['children'] ) ) {
			$active = 'aktuality' === $item['slug'] && is_singular( 'post' );
			$out   .= '<li' . ( $active ? ' class="is-active"' : '' ) . '><a href="' . esc_url( podbelohorska_page_url( $item['slug'] ) ) . '"' . ( $is_current ? ' aria-current="page"' : '' ) . '>' . esc_html( $item['label'] ) . '</a></li>';
			continue;
		}

		$active = $is_current || ( $page && in_array( (int) $page->ID, $ancestors, true ) );
		$sub    = '';
		foreach ( $item['children'] as $slug => $label ) {
			$child         = podbelohorska_get_page( $slug );
			$child_current = $child && (int) $child->ID === $current;
			$active        = $active || $child_current;
			$sub          .= '<li><a href="' . esc_url( podbelohorska_page_url( $slug ) ) . '"' . ( $child_current ? ' aria-current="page"' : '' ) . '>' . esc_html( $label ) . '</a></li>';
		}
		$slugs   = array_keys( $item['children'] );
		$top_url = $page ? get_permalink( $page ) : podbelohorska_page_url( $slugs[0] );
		$out    .= '<li class="has-sub' . ( $active ? ' is-active' : '' ) . '"><a href="' . esc_url( $top_url ) . '">' . esc_html( $item['label'] ) . '</a><ul class="submenu">' . $sub . '</ul></li>';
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
	foreach ( podbelohorska_footer_menu_structure() as $slug => $label ) {
		$out .= '<li><a href="' . esc_url( podbelohorska_page_url( $slug ) ) . '">' . esc_html( $label ) . '</a></li>';
	}
	$out .= '</ul>';

	if ( isset( $args['echo'] ) && ! $args['echo'] ) {
		return $out;
	}
	echo $out; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escapováno výše.
}
