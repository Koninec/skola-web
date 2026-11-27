<?php
/**
 * Výpis článků seskupený podle školních roků – jako aktuality.njk webu Eleventy.
 * Použito v home.php (stránka Aktuality) a archive.php, pracuje s hlavním dotazem.
 *
 * @package Podbelohorska
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$podbelohorska_archive_page = podbelohorska_archive_page();
?>
<div class="container page-layout">
	<?php podbelohorska_news_subnav(); ?>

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
						<p><?php the_post_thumbnail( 'large', array( 'loading' => 'lazy' ) ); ?></p>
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

		<?php if ( $podbelohorska_archive_page && is_home() && ! is_paged() ) : ?>
			<h2 class="year-heading" id="archiv"><?php esc_html_e( 'Starší aktuality', 'podbelohorska' ); ?></h2>
			<?php if ( has_excerpt( $podbelohorska_archive_page ) ) : ?>
				<p><?php echo esc_html( wp_strip_all_tags( get_the_excerpt( $podbelohorska_archive_page ) ) ); ?></p>
			<?php endif; ?>
			<p><a class="btn" href="<?php echo esc_url( get_permalink( $podbelohorska_archive_page ) ); ?>"><?php echo esc_html( wp_strip_all_tags( get_the_title( $podbelohorska_archive_page ) ) ); ?> →</a></p>
		<?php endif; ?>
	</div>
</div>
