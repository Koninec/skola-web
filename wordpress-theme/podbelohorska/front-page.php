<?php
/**
 * Úvodní stránka.
 *
 * Úvodní pruh a „Nejbližší termíny“ se nastavují v Vzhled → Přizpůsobit → Úvodní stránka,
 * aktuality = 5 nejnovějších příspěvků, „O škole“ = první odstavec stránky zakladni-informace.
 *
 * @package Podbelohorska
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$podbelohorska_hero_image = podbelohorska_mod( 'hero_image' );
$podbelohorska_hero_style = '';
if ( '' !== $podbelohorska_hero_image ) {
	$podbelohorska_hero_style = 'background: linear-gradient(90deg, rgba(0, 0, 0, .75) 0%, rgba(0, 0, 0, .35) 60%, rgba(0, 0, 0, .15) 100%), url(\'' . podbelohorska_css_url( $podbelohorska_hero_image ) . '\') center / cover no-repeat, #141414;';
}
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
			<?php
			$podbelohorska_tiles = array(
				'skolni-rok'  => __( 'Školní rok', 'podbelohorska' ),
				'jidelna'     => __( 'Školní jídelna', 'podbelohorska' ),
				'druzina'     => __( 'Školní družina', 'podbelohorska' ),
				'fotogalerie' => __( 'Fotogalerie', 'podbelohorska' ),
			);
			$podbelohorska_i     = 0;
			foreach ( $podbelohorska_tiles as $podbelohorska_slug => $podbelohorska_label ) :
				++$podbelohorska_i;
				$podbelohorska_tile_page = podbelohorska_get_page( $podbelohorska_slug );
				if ( $podbelohorska_tile_page ) {
					$podbelohorska_label = wp_strip_all_tags( get_the_title( $podbelohorska_tile_page ) );
				}
				?>
				<a class="tile tile-<?php echo (int) $podbelohorska_i; ?>" href="<?php echo esc_url( podbelohorska_page_url( $podbelohorska_slug ) ); ?>"><span class="tile-caption"><?php echo esc_html( $podbelohorska_label ); ?></span></a>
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
	if ( $podbelohorska_news->have_posts() ) :
		$podbelohorska_fallback_images = array( 'ph-a', 'ph-b', 'ph-c', 'ph-d', 'ph-e' );
		$podbelohorska_n               = 0;
		?>
	<!-- AKTUALITY -->
	<section class="section" id="aktuality">
		<div class="container">
			<div class="section-head">
				<h2><?php esc_html_e( 'Aktuality', 'podbelohorska' ); ?></h2>
				<a class="more-link" href="<?php echo esc_url( podbelohorska_news_url() ); ?>"><?php esc_html_e( 'Všechny aktuality', 'podbelohorska' ); ?></a>
			</div>
			<div class="news-grid">
				<?php
				while ( $podbelohorska_news->have_posts() ) :
					$podbelohorska_news->the_post();
					$podbelohorska_title = wp_strip_all_tags( get_the_title() );
					$podbelohorska_thumb = has_post_thumbnail() ? get_the_post_thumbnail_url( null, 0 === $podbelohorska_n ? 'large' : 'medium_large' ) : '';
					?>
					<article class="<?php echo 0 === $podbelohorska_n ? 'card card-featured' : 'card'; ?>">
						<?php if ( $podbelohorska_thumb ) : ?>
							<?php
							$podbelohorska_alt = trim( (string) get_post_meta( get_post_thumbnail_id(), '_wp_attachment_image_alt', true ) );
							if ( '' === $podbelohorska_alt ) {
								$podbelohorska_alt = $podbelohorska_title;
							}
							?>
							<div class="card-img ph" role="img" aria-label="<?php echo esc_attr( $podbelohorska_alt ); ?>" style="<?php echo esc_attr( "background-image: url('" . podbelohorska_css_url( $podbelohorska_thumb ) . "')" ); ?>"></div>
						<?php else : ?>
							<?php /* translators: %s: název článku */ ?>
							<div class="card-img ph <?php echo esc_attr( $podbelohorska_fallback_images[ $podbelohorska_n % 5 ] ); ?>" role="img" aria-label="<?php echo esc_attr( sprintf( __( 'Ilustrační obrázek – %s', 'podbelohorska' ), $podbelohorska_title ) ); ?>"></div>
						<?php endif; ?>
						<div class="card-body">
							<h3><a href="<?php echo esc_url( get_permalink() ); ?>"><?php echo esc_html( $podbelohorska_title ); ?></a></h3>
							<p class="card-date"><?php echo podbelohorska_post_date_html(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escapováno ve funkci. ?></p>
							<p class="card-text"><?php echo esc_html( wp_strip_all_tags( get_the_excerpt() ) ); ?></p>
							<span class="card-more"><?php esc_html_e( 'Přečti si více →', 'podbelohorska' ); ?></span>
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
	<?php endif; ?>

	<!-- O ŠKOLE -->
	<section class="section section-alt" id="o-skole">
		<div class="container">
			<div class="feature">
				<div class="feature-media">
					<img class="feature-logo" src="<?php echo esc_url( podbelohorska_logo_url() ); ?>" alt="<?php echo esc_attr( podbelohorska_logo_alt() ); ?>">
				</div>
				<div class="feature-text">
					<h2><?php esc_html_e( 'O škole', 'podbelohorska' ); ?></h2>
					<p><?php echo esc_html( podbelohorska_about_text() ); ?></p>
					<?php $podbelohorska_points = podbelohorska_lines( podbelohorska_mod( 'about_points' ) ); ?>
					<?php if ( $podbelohorska_points ) : ?>
						<ul class="check-list">
							<?php foreach ( $podbelohorska_points as $podbelohorska_point ) : ?>
								<li><?php echo esc_html( $podbelohorska_point ); ?></li>
							<?php endforeach; ?>
						</ul>
					<?php endif; ?>
					<a class="btn" href="<?php echo esc_url( podbelohorska_page_url( 'zakladni-informace' ) ); ?>"><?php esc_html_e( 'Více o škole', 'podbelohorska' ); ?></a>
				</div>
			</div>
		</div>
	</section>

	<?php $podbelohorska_dates = podbelohorska_upcoming_dates( 4 ); ?>
	<?php if ( $podbelohorska_dates ) : ?>
	<!-- NEJBLIŽŠÍ TERMÍNY -->
	<section class="section" id="terminy" aria-labelledby="terminy-nadpis">
		<div class="container">
			<div class="section-head">
				<h2 id="terminy-nadpis"><?php esc_html_e( 'Nejbližší termíny', 'podbelohorska' ); ?></h2>
				<a class="more-link" href="<?php echo esc_url( podbelohorska_page_url( 'skolni-rok' ) ); ?>"><?php esc_html_e( 'Celý školní rok', 'podbelohorska' ); ?></a>
			</div>
			<ul class="dates">
				<?php foreach ( $podbelohorska_dates as $podbelohorska_date ) : ?>
					<?php
					$podbelohorska_link = podbelohorska_link( $podbelohorska_date['link'] );
					if ( '' === $podbelohorska_link ) {
						$podbelohorska_link = podbelohorska_page_url( 'skolni-rok' );
					}
					$podbelohorska_meta = '' !== $podbelohorska_date['meta'] ? $podbelohorska_date['meta'] : podbelohorska_weekday( $podbelohorska_date['date'] );
					?>
					<li>
						<a class="date-card" href="<?php echo esc_url( $podbelohorska_link ); ?>">
							<time class="date-card-date" datetime="<?php echo esc_attr( $podbelohorska_date['date'] ); ?>"><span class="date-card-day"><?php echo (int) substr( $podbelohorska_date['date'], 8, 2 ); ?>.</span> <span class="date-card-month"><?php echo esc_html( podbelohorska_month_genitive( (int) substr( $podbelohorska_date['date'], 5, 2 ) ) ); ?></span></time>
							<span class="date-card-label"><?php echo esc_html( $podbelohorska_date['label'] ); ?></span>
							<?php if ( '' !== $podbelohorska_meta ) : ?>
								<span class="date-card-meta"><?php echo esc_html( $podbelohorska_meta ); ?></span>
							<?php endif; ?>
						</a>
					</li>
				<?php endforeach; ?>
			</ul>
		</div>
	</section>
	<?php endif; ?>

	<!-- RYCHLÝ KONTAKT -->
	<section class="contact-band" id="kontakt" aria-labelledby="kontakt-nadpis">
		<div class="container contact-strip">
			<h2 class="contact-strip-title" id="kontakt-nadpis"><?php esc_html_e( 'Rychlý kontakt', 'podbelohorska' ); ?></h2>
			<ul class="contact-strip-list">
				<?php
				$podbelohorska_contacts = array(
					array( __( 'Kancelář', 'podbelohorska' ), podbelohorska_mod( 'phone_office' ), 'tel' ),
					array( __( 'Ředitel', 'podbelohorska' ), podbelohorska_mod( 'phone_director' ), 'tel' ),
					array( __( 'Vedoucí ŠD', 'podbelohorska' ), podbelohorska_mod( 'phone_sd' ), 'tel' ),
					array( __( 'E-mail', 'podbelohorska' ), podbelohorska_mod( 'email' ), 'mail' ),
				);
				foreach ( $podbelohorska_contacts as $podbelohorska_contact ) :
					if ( '' === $podbelohorska_contact[1] ) {
						continue;
					}
					?>
					<li class="contact-strip-item">
						<span class="contact-strip-role"><?php echo esc_html( $podbelohorska_contact[0] ); ?></span>
						<?php
						if ( 'tel' === $podbelohorska_contact[2] ) {
							podbelohorska_phone_link( $podbelohorska_contact[1] );
						} else {
							podbelohorska_email_link( $podbelohorska_contact[1] );
						}
						?>
					</li>
				<?php endforeach; ?>
			</ul>
			<a class="btn contact-strip-btn" href="<?php echo esc_url( podbelohorska_page_url( 'kontakty' ) ); ?>"><?php esc_html_e( 'Všechny kontakty', 'podbelohorska' ); ?></a>
		</div>
	</section>
<?php
get_footer();
