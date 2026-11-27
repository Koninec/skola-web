<?php
/**
 * Patička webu (stejné značkování jako base.njk webu Eleventy).
 *
 * Kontakty, zvonění a řádek pod patičkou: Vzhled → Přizpůsobit → Kontakty a údaje školy.
 *
 * @package Podbelohorska
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
	</main>

	<footer class="site-footer">
		<div class="container footer-grid">
			<div>
				<h2 class="footer-title"><?php esc_html_e( 'Menu', 'podbelohorska' ); ?></h2>
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'footer',
						'container'      => false,
						'menu_class'     => 'footer-links',
						'items_wrap'     => '<ul class="%2$s">%3$s</ul>',
						'depth'          => 1,
						'walker'         => new Podbelohorska_Walker_Nav_Menu( true ),
						'fallback_cb'    => 'podbelohorska_fallback_footer_menu',
					)
				);
				?>
			</div>
			<div>
				<h2 class="footer-title"><?php esc_html_e( 'Kontaktujte nás', 'podbelohorska' ); ?></h2>
				<p><?php echo esc_html( podbelohorska_mod( 'address_street' ) ); ?><br><?php echo esc_html( podbelohorska_mod( 'address_city' ) ); ?></p>
				<p>
					<?php if ( podbelohorska_mod( 'phone_director' ) ) : ?>
						<?php esc_html_e( 'Ředitel:', 'podbelohorska' ); ?> <?php podbelohorska_phone_link( podbelohorska_mod( 'phone_director' ) ); ?><br>
					<?php endif; ?>
					<?php if ( podbelohorska_mod( 'phone_office' ) ) : ?>
						<?php esc_html_e( 'Kancelář:', 'podbelohorska' ); ?> <?php podbelohorska_phone_link( podbelohorska_mod( 'phone_office' ) ); ?><br>
					<?php endif; ?>
					<?php if ( podbelohorska_mod( 'email' ) ) : ?>
						<?php podbelohorska_email_link( podbelohorska_mod( 'email' ) ); ?>
					<?php endif; ?>
				</p>
				<p class="footer-ext">
					<?php if ( podbelohorska_mod( 'edupage_url' ) ) : ?>
						<a class="btn" href="<?php echo esc_url( podbelohorska_mod( 'edupage_url' ) ); ?>">EduPage</a>
					<?php endif; ?>
					<?php if ( podbelohorska_mod( 'praha5_url' ) ) : ?>
						<a class="footer-link-ext" href="<?php echo esc_url( podbelohorska_mod( 'praha5_url' ) ); ?>"><?php esc_html_e( 'Městská část Praha 5', 'podbelohorska' ); ?></a>
					<?php endif; ?>
					<?php if ( podbelohorska_mod( 'facebook_url' ) ) : ?>
						<a class="footer-link-ext" href="<?php echo esc_url( podbelohorska_mod( 'facebook_url' ) ); ?>">Facebook</a>
					<?php endif; ?>
				</p>
			</div>
			<div>
				<h2 class="footer-title"><?php esc_html_e( 'Zvonění', 'podbelohorska' ); ?></h2>
				<table class="hours hours-footer">
					<caption class="visually-hidden"><?php esc_html_e( 'Rozpis zvonění', 'podbelohorska' ); ?></caption>
					<tbody>
						<?php foreach ( podbelohorska_bell_schedule() as $podbelohorska_row ) : ?>
							<tr><th scope="row"><?php echo esc_html( $podbelohorska_row[0] ); ?></th><td><?php echo esc_html( $podbelohorska_row[1] ); ?></td></tr>
						<?php endforeach; ?>
					</tbody>
				</table>
			</div>
		</div>
		<?php $podbelohorska_note = podbelohorska_mod( 'footer_note' ); ?>
		<?php if ( '' !== $podbelohorska_note ) : ?>
		<div class="container footer-bottom">
			<p><?php echo podbelohorska_sanitize_inline_html( $podbelohorska_note ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_kses ve funkci. ?></p>
		</div>
		<?php endif; ?>
	</footer>

	<?php wp_footer(); ?>
</body>
</html>
