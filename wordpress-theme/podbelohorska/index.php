<?php
/**
 * Záložní šablona (mimo jiné výsledky hledání).
 *
 * @package Podbelohorska
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

if ( is_search() ) {
	/* translators: %s: hledaný výraz */
	$podbelohorska_title = sprintf( __( 'Hledání: %s', 'podbelohorska' ), get_search_query( false ) );
} elseif ( is_archive() ) {
	$podbelohorska_title = wp_strip_all_tags( get_the_archive_title() );
} else {
	$podbelohorska_title = podbelohorska_news_title();
}

podbelohorska_page_head(
	$podbelohorska_title,
	'',
	'',
	array(
		podbelohorska_home_crumb(),
		array(
			'label' => $podbelohorska_title,
			'url'   => '',
		),
	)
);
?>
	<div class="container page-layout no-sidebar">
		<div class="prose">
			<?php if ( is_search() ) : ?>
				<?php get_search_form(); ?>
			<?php endif; ?>

			<?php if ( have_posts() ) : ?>
				<?php
				while ( have_posts() ) :
					the_post();
					?>
					<article class="article">
						<h2><a href="<?php echo esc_url( get_permalink() ); ?>"><?php echo esc_html( wp_strip_all_tags( get_the_title() ) ); ?></a></h2>
						<?php if ( 'post' === get_post_type() ) : ?>
							<p class="article-date"><?php echo podbelohorska_post_date_html(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escapováno ve funkci. ?></p>
						<?php endif; ?>
						<p><?php echo esc_html( wp_strip_all_tags( get_the_excerpt() ) ); ?></p>
					</article>
				<?php endwhile; ?>

				<?php
				the_posts_pagination(
					array(
						'prev_text' => __( '← Předchozí', 'podbelohorska' ),
						'next_text' => __( 'Další →', 'podbelohorska' ),
					)
				);
				?>
			<?php else : ?>
				<p><?php esc_html_e( 'Nic nebylo nalezeno.', 'podbelohorska' ); ?></p>
			<?php endif; ?>
		</div>
	</div>
<?php
get_footer();
