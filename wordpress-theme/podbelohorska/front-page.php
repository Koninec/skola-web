<?php
/**
 * Úvodní stránka – stejné sekce a značkování jako index.njk + home.njk webu Eleventy:
 * úvodní pruh, dlaždice, 5 nejnovějších aktualit, O škole, Nejbližší termíny, Rychlý kontakt.
 *
 * Texty: Vzhled → Přizpůsobit → Úvodní stránka – texty; termíny: → Nejbližší termíny;
 * telefony: → Kontakty a údaje školy.
 *
 * @package Podbelohorska
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$podbelohorska_hero_image  = podbelohorska_mod( 'hero_image' );
$podbelohorska_hero_style  = '' !== $podbelohorska_hero_image ? "--hero-img: url('" . podbelohorska_css_url( $podbelohorska_hero_image ) . "')" : '';
$podbelohorska_hero_text   = podbelohorska_mod( 'hero_text' );
$podbelohorska_hero_button = podbelohorska_mod( 'hero_button_text' );
?>
	<!-- HERO -->
	<section class="hero"<?php echo $podbelohorska_hero_style ? ' style="' . esc_attr( $podbelohorska_hero_style ) . '"' : ''; ?>>
		<div class="container hero-inner">
			<h1><?php echo esc_html( podbelohorska_mod( 'hero_title' ) ); ?></h1>
			<?php if ( '' !== $podbelohorska_hero_text ) : ?>
				<p><?php echo esc_html( $podbelohorska_hero_text ); ?></p>
			<?php endif; ?>
			<?php if ( '' !== $podbelohorska_hero_button ) : ?>
				<a class="btn" href="<?php echo esc_url( podbelohorska_link( podbelohorska_mod( 'hero_button_url' ) ) ); ?>"><?php echo esc_html( $podbelohorska_hero_button ); ?></a>
			<?php endif; ?>
		</div>
	</section>

	<!-- RYCHLÉ DLAŽDICE -->
	<section class="tiles-band" aria-label="<?php esc_attr_e( 'Rychlé odkazy', 'podbelohorska' ); ?>">
		<div class="container tiles">
			<?php foreach ( podbelohorska_tiles() as $podbelohorska_i => $podbelohorska_tile ) : ?>
				<?php $podbelohorska_tile_style = '' !== $podbelohorska_tile['image'] ? "background-image: url('" . podbelohorska_css_url( podbelohorska_link( $podbelohorska_tile['image'] ) ) . "')" : ''; ?>
				<a class="tile tile-<?php echo (int) $podbelohorska_i + 1; ?>" href="<?php echo esc_url( podbelohorska_link( $podbelohorska_tile['url'] ) ); ?>"<?php echo $podbelohorska_tile_style ? ' style="' . esc_attr( $podbelohorska_tile_style ) . '"' : ''; ?>><span class="tile-caption"><?php echo esc_html( $podbelohorska_tile['title'] ); ?></span></a>
			<?php endforeach; ?>
		</div>
	</section>

	<?php
	$podbelohorska_news = new WP_Query(
		array(
			'post_type'           => 'post',
			'post_status'         => 'publish',
			'posts_per_page'      => 5,
			'ignore_sticky_posts' => true,
			'no_found_rows'       => true,
		)
	);
	?>
	<!-- AKTUALITY (5 nejnovějších článků) -->
	<section class="section" id="aktuality">
		<div class="container">
			<div class="section-head">
				<h2><?php echo esc_html( podbelohorska_mod( 'news_title' ) ); ?></h2>
				<a class="more-link" href="<?php echo esc_url( podbelohorska_news_url() ); ?>"><?php echo esc_html( podbelohorska_mod( 'news_more' ) ); ?></a>
			</div>
			<div class="news-grid">
				<?php
				$podbelohorska_n = 0;
				while ( $podbelohorska_news->have_posts() ) :
					$podbelohorska_news->the_post();
					$podbelohorska_post  = get_post();
					$podbelohorska_title = trim( (string) get_post_meta( $podbelohorska_post->ID, 'karta_nadpis', true ) );
					if ( '' === $podbelohorska_title ) {
						$podbelohorska_title = wp_strip_all_tags( get_the_title() );
					}
					$podbelohorska_thumb = has_post_thumbnail() ? get_the_post_thumbnail_url( null, 0 === $podbelohorska_n ? 'large' : 'medium_large' ) : '';
					?>
					<article class="<?php echo 0 === $podbelohorska_n ? 'card card-featured' : 'card'; ?>">
						<?php if ( $podbelohorska_thumb ) : ?>
							<?php
							$podbelohorska_alt = trim( (string) get_post_meta( get_post_thumbnail_id(), '_wp_attachment_image_alt', true ) );
							if ( '' === $podbelohorska_alt ) {
								$podbelohorska_alt = wp_strip_all_tags( get_the_title() );
							}
							?>
							<div class="card-img ph" style="<?php echo esc_attr( "background-image: url('" . podbelohorska_css_url( $podbelohorska_thumb ) . "')" ); ?>" role="img" aria-label="<?php echo esc_attr( $podbelohorska_alt ); ?>"></div>
						<?php else : ?>
							<div class="card-img ph <?php echo esc_attr( podbelohorska_placeholder_class( $podbelohorska_post->post_name ) ); ?>" aria-hidden="true"></div>
						<?php endif; ?>
						<div class="card-body">
							<h3><a href="<?php echo esc_url( get_permalink() ); ?>"><?php echo esc_html( $podbelohorska_title ); ?></a></h3>
							<p class="card-date"><?php echo podbelohorska_post_date_html( $podbelohorska_post, trim( (string) get_post_meta( $podbelohorska_post->ID, 'karta_datum', true ) ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escapováno ve funkci. ?><?php echo esc_html( (string) get_post_meta( $podbelohorska_post->ID, 'karta_doplnek', true ) ); ?></p>
							<p class="card-text"><?php echo esc_html( podbelohorska_card_text( $podbelohorska_post ) ); ?></p>
							<span class="card-more"><?php esc_html_e( 'Přečtěte si více →', 'podbelohorska' ); ?></span>
						</div>
					</article>
					<?php
					++$podbelohorska_n;
				endwhile;
				wp_reset_postdata();
				?>
			</div>
		</div>
	</section>

	<!-- O ŠKOLE -->
	<section class="section section-alt" id="o-skole">
		<div class="container">
			<div class="feature">
				<div class="feature-media">
					<img class="feature-logo" src="<?php echo esc_url( podbelohorska_logo_url() ); ?>" alt="<?php echo esc_attr( podbelohorska_logo_alt() ); ?>">
				</div>
				<div class="feature-text">
					<h2><?php echo esc_html( podbelohorska_mod( 'about_title' ) ); ?></h2>
					<p><?php echo esc_html( podbelohorska_mod( 'about_text' ) ); ?></p>
					<?php $podbelohorska_points = podbelohorska_lines( podbelohorska_mod( 'about_points' ) ); ?>
					<?php if ( $podbelohorska_points ) : ?>
						<ul class="check-list">
							<?php foreach ( $podbelohorska_points as $podbelohorska_point ) : ?>
								<li><?php echo esc_html( $podbelohorska_point ); ?></li>
							<?php endforeach; ?>
						</ul>
					<?php endif; ?>
					<?php if ( '' !== podbelohorska_mod( 'about_button' ) ) : ?>
						<a class="btn" href="<?php echo esc_url( podbelohorska_link( podbelohorska_mod( 'about_url' ) ) ); ?>"><?php echo esc_html( podbelohorska_mod( 'about_button' ) ); ?></a>
					<?php endif; ?>
				</div>
			</div>
		</div>
	</section>

	<?php $podbelohorska_dates = podbelohorska_upcoming_dates(); ?>
	<!-- NEJBLIŽŠÍ TERMÍNY (proběhlé se skryjí samy) -->
	<section class="section" id="terminy" aria-labelledby="terminy-nadpis">
		<div class="container">
			<div class="section-head">
				<h2 id="terminy-nadpis"><?php echo esc_html( podbelohorska_mod( 'dates_title' ) ); ?></h2>
				<a class="more-link" href="<?php echo esc_url( podbelohorska_link( podbelohorska_mod( 'dates_more_url' ) ) ); ?>"><?php echo esc_html( podbelohorska_mod( 'dates_more' ) ); ?></a>
			</div>
			<?php if ( $podbelohorska_dates ) : ?>
			<ul class="dates">
				<?php foreach ( $podbelohorska_dates as $podbelohorska_date ) : ?>
					<?php
					$podbelohorska_link = podbelohorska_link( $podbelohorska_date['link'] );
					if ( '' === $podbelohorska_link ) {
						$podbelohorska_link = podbelohorska_page_url( 'skolni-rok' );
					}
					?>
					<li>
						<a class="date-card" href="<?php echo esc_url( $podbelohorska_link ); ?>">
							<time class="date-card-date" datetime="<?php echo esc_attr( $podbelohorska_date['date'] ); ?>"><span class="date-card-day"><?php echo (int) substr( $podbelohorska_date['date'], 8, 2 ); ?>.</span> <span class="date-card-month"><?php echo esc_html( podbelohorska_month_genitive( (int) substr( $podbelohorska_date['date'], 5, 2 ) ) ); ?></span></time>
							<span class="date-card-label"><?php echo esc_html( $podbelohorska_date['label'] ); ?></span>
							<span class="date-card-meta"><?php echo esc_html( $podbelohorska_date['meta'] ); ?><?php echo ( '' !== $podbelohorska_date['meta'] && '' !== $podbelohorska_date['until'] ) ? ', ' : ''; ?><?php if ( '' !== $podbelohorska_date['until'] ) : ?><?php esc_html_e( 'do', 'podbelohorska' ); ?> <time datetime="<?php echo esc_attr( $podbelohorska_date['until'] ); ?>"><?php echo esc_html( podbelohorska_format_date( $podbelohorska_date['until'] ) ); ?></time><?php endif; ?></span>
						</a>
					</li>
				<?php endforeach; ?>
			</ul>
			<?php else : ?>
			<p><?php echo esc_html( podbelohorska_mod( 'dates_empty' ) ); ?></p>
			<?php endif; ?>
		</div>
	</section>

	<!-- RYCHLÝ KONTAKT -->
	<section class="contact-band" id="kontakt" aria-labelledby="kontakt-nadpis">
		<div class="container contact-strip">
			<h2 class="contact-strip-title" id="kontakt-nadpis"><?php echo esc_html( podbelohorska_mod( 'contact_title' ) ); ?></h2>
			<ul class="contact-strip-list">
				<?php foreach ( podbelohorska_quick_contacts() as $podbelohorska_contact ) : ?>
					<li class="contact-strip-item">
						<span class="contact-strip-role"><?php echo esc_html( $podbelohorska_contact['role'] ); ?></span>
						<?php podbelohorska_phone_link( $podbelohorska_contact['phone'] ); ?>
					</li>
				<?php endforeach; ?>
				<?php if ( podbelohorska_mod( 'email' ) ) : ?>
					<li class="contact-strip-item">
						<span class="contact-strip-role"><?php esc_html_e( 'E-mail', 'podbelohorska' ); ?></span>
						<?php podbelohorska_email_link( podbelohorska_mod( 'email' ) ); ?>
					</li>
				<?php endif; ?>
			</ul>
			<a class="btn contact-strip-btn" href="<?php echo esc_url( podbelohorska_link( podbelohorska_mod( 'contact_more_url' ) ) ); ?>"><?php echo esc_html( podbelohorska_mod( 'contact_more' ) ); ?></a>
		</div>
	</section>
<?php
get_footer();
