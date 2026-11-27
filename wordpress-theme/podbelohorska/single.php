<?php
/**
 * Jeden článek (aktualita).
 *
 * @package Podbelohorska
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

while ( have_posts() ) :
	the_post();

	podbelohorska_page_head(
		get_the_title(),
		'',
		podbelohorska_page_image_url( (int) get_option( 'page_for_posts' ) ),
		array(
			podbelohorska_home_crumb(),
			array(
				'label' => podbelohorska_news_title(),
				'url'   => podbelohorska_news_url(),
			),
			array(
				'label' => get_the_title(),
				'url'   => '',
			),
		)
	);
	?>
	<div class="container page-layout no-sidebar">
		<div class="prose">
			<article class="article" id="<?php echo esc_attr( get_post_field( 'post_name', get_the_ID() ) ); ?>">
				<p class="article-date"><?php echo podbelohorska_post_date_html(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escapováno ve funkci. ?></p>
				<?php if ( has_post_thumbnail() ) : ?>
					<p class="article-thumb"><?php the_post_thumbnail( 'large' ); ?></p>
				<?php endif; ?>
				<?php
				the_content();
				wp_link_pages();
				?>
			</article>

			<?php
			the_post_navigation(
				array(
					'prev_text'          => '← %title',
					'next_text'          => '%title →',
					'screen_reader_text' => __( 'Další články', 'podbelohorska' ),
				)
			);
			?>

			<p><a class="btn" href="<?php echo esc_url( podbelohorska_news_url() ); ?>"><?php esc_html_e( 'Všechny aktuality', 'podbelohorska' ); ?></a></p>
		</div>
	</div>
	<?php
endwhile;

get_footer();
