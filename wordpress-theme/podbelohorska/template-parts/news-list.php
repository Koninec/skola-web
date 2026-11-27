<?php
/**
 * Výpis článků seskupený podle školních roků (jako aktuality.html).
 * Použito v home.php a archive.php, pracuje s hlavním dotazem.
 *
 * @package Podbelohorska
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

global $wp_query;

$podbelohorska_years = array();
foreach ( (array) $wp_query->posts as $podbelohorska_item ) {
	$podbelohorska_years[ podbelohorska_school_year( $podbelohorska_item ) ] = true;
}
$podbelohorska_archive_page = podbelohorska_get_page( 'archiv-aktualit' );
$podbelohorska_subnav_title = __( 'Školní roky', 'podbelohorska' );
$podbelohorska_with_subnav  = $podbelohorska_years || $podbelohorska_archive_page;
?>
<div class="container page-layout<?php echo $podbelohorska_with_subnav ? '' : ' no-sidebar'; ?>">
	<?php if ( $podbelohorska_with_subnav ) : ?>
		<nav class="subnav" aria-label="<?php echo esc_attr( $podbelohorska_subnav_title ); ?>">
			<h2 class="subnav-title"><?php echo esc_html( $podbelohorska_subnav_title ); ?></h2>
			<ul>
				<?php foreach ( array_keys( $podbelohorska_years ) as $podbelohorska_year ) : ?>
					<li><a href="#<?php echo esc_attr( podbelohorska_school_year_id( $podbelohorska_year ) ); ?>"><?php echo esc_html( $podbelohorska_year ); ?></a></li>
				<?php endforeach; ?>
				<?php if ( $podbelohorska_archive_page ) : ?>
					<li><a href="<?php echo esc_url( get_permalink( $podbelohorska_archive_page ) ); ?>"><?php esc_html_e( 'Starší aktuality', 'podbelohorska' ); ?></a></li>
				<?php endif; ?>
			</ul>
		</nav>
	<?php endif; ?>

	<div class="prose">
		<?php if ( have_posts() ) : ?>
			<?php
			$podbelohorska_current_year = '';
			while ( have_posts() ) :
				the_post();
				$podbelohorska_year = podbelohorska_school_year();
				if ( $podbelohorska_year !== $podbelohorska_current_year ) :
					$podbelohorska_current_year = $podbelohorska_year;
					?>
					<?php /* translators: %s: školní rok, např. 2026/2027 */ ?>
					<h2 class="year-heading" id="<?php echo esc_attr( podbelohorska_school_year_id( $podbelohorska_year ) ); ?>"><?php echo esc_html( sprintf( __( 'Školní rok %s', 'podbelohorska' ), $podbelohorska_year ) ); ?></h2>
				<?php endif; ?>

				<article class="article" id="<?php echo esc_attr( get_post_field( 'post_name', get_the_ID() ) ); ?>">
					<h2><a href="<?php echo esc_url( get_permalink() ); ?>"><?php echo esc_html( wp_strip_all_tags( get_the_title() ) ); ?></a></h2>
					<p class="article-date"><?php echo podbelohorska_post_date_html(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escapováno ve funkci. ?></p>
					<?php if ( has_post_thumbnail() ) : ?>
						<p class="article-thumb"><?php the_post_thumbnail( 'large' ); ?></p>
					<?php endif; ?>
					<?php the_content( esc_html__( 'Číst dál', 'podbelohorska' ) ); ?>
				</article>
			<?php endwhile; ?>

			<?php
			the_posts_pagination(
				array(
					'prev_text'          => __( '← Novější', 'podbelohorska' ),
					'next_text'          => __( 'Starší →', 'podbelohorska' ),
					'screen_reader_text' => __( 'Stránkování aktualit', 'podbelohorska' ),
				)
			);
			?>
		<?php else : ?>
			<p><?php esc_html_e( 'Zatím zde nejsou žádné aktuality.', 'podbelohorska' ); ?></p>
		<?php endif; ?>

		<?php if ( $podbelohorska_archive_page && ! is_paged() ) : ?>
			<p><a class="btn" href="<?php echo esc_url( get_permalink( $podbelohorska_archive_page ) ); ?>"><?php esc_html_e( 'Starší aktuality', 'podbelohorska' ); ?></a></p>
		<?php endif; ?>
	</div>
</div>
