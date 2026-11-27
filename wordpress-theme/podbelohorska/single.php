<?php
/**
 * Jeden článek (aktualita) – jako article.njk webu Eleventy.
 *
 * @package Podbelohorska
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

while ( have_posts() ) :
	the_post();

	$podbelohorska_is_post = 'post' === get_post_type();
	$podbelohorska_crumbs  = array( podbelohorska_home_crumb() );
	if ( $podbelohorska_is_post ) {
		$podbelohorska_crumbs[] = array(
			'label' => podbelohorska_news_title(),
			'url'   => podbelohorska_news_url(),
		);
	}
	$podbelohorska_crumbs[] = array(
		'label' => get_the_title(),
		'url'   => '',
	);

	podbelohorska_page_head(
		get_the_title(),
		'',
		podbelohorska_page_image_url( podbelohorska_news_page_id() ),
		$podbelohorska_crumbs
	);
	?>
	<div class="container page-layout<?php echo $podbelohorska_is_post ? '' : ' no-sidebar'; ?>">
		<?php
		if ( $podbelohorska_is_post ) {
			podbelohorska_news_subnav();
		}
		?>

		<div class="prose">
			<article class="article" id="<?php echo esc_attr( get_post_field( 'post_name', get_the_ID() ) ); ?>">
				<p class="article-date"><?php echo podbelohorska_post_date_html(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escapováno ve funkci. ?></p>
				<?php if ( has_post_thumbnail() ) : ?>
					<p><?php the_post_thumbnail( 'large', array( 'loading' => 'lazy' ) ); ?></p>
				<?php endif; ?>
				<?php
				the_content();
				wp_link_pages();
				?>
			</article>
			<?php if ( $podbelohorska_is_post ) : ?>
				<p><a class="btn" href="<?php echo esc_url( podbelohorska_news_url() ); ?>">← <?php esc_html_e( 'Všechny aktuality', 'podbelohorska' ); ?></a></p>
			<?php endif; ?>
		</div>
	</div>
	<?php
endwhile;

get_footer();
