<?php defined( 'ABSPATH' ) || exit; ?>
</main>
<?php get_template_part( 'template-parts/booking-bar' ); ?>
<footer class="ehc-footer">
	<div class="ehc-container">
		<div class="ehc-footer__top">
			<div class="ehc-footer__brand">
				<?php ehc_logo( ehc_opt( 'general', 'logo_light' ), 'ehc-logo ehc-logo--light', 'gold' ); ?>
				<?php if ( ehc_opt( 'footer', 'tagline' ) ) : ?><p class="ehc-footer__tagline"><?php echo esc_html( ehc_opt( 'footer', 'tagline' ) ); ?></p><?php endif; ?>
			</div>

			<?php foreach ( ehc_opt( 'contact', 'places' ) as $ehc_place ) : ?>
				<div class="ehc-footer__col">
					<?php if ( $ehc_place['city'] ) : ?><p class="ehc-footer__title"><?php echo esc_html( $ehc_place['city'] ); ?></p><?php endif; ?>
					<?php foreach ( preg_split( '/\R/', trim( $ehc_place['address'] ) ) as $ehc_line ) : ?>
						<?php if ( '' !== trim( $ehc_line ) ) : ?><p><?php echo esc_html( trim( $ehc_line ) ); ?></p><?php endif; ?>
					<?php endforeach; ?>
					<?php if ( $ehc_place['phone'] ) : ?><p><?php echo ehc_contact_value( $ehc_place['phone'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in helper. ?></p><?php endif; ?>
				</div>
			<?php endforeach; ?>

			<?php if ( has_nav_menu( 'footer' ) ) : ?>
				<nav class="ehc-footer__col" aria-label="<?php echo esc_attr( ehc_text( 'menu_title' ) ); ?>">
					<p class="ehc-footer__title"><?php echo esc_html( ehc_text( 'menu_title' ) ); ?></p>
					<?php wp_nav_menu( array( 'theme_location' => 'footer', 'container' => false, 'menu_class' => 'ehc-footer__list', 'depth' => 1, 'fallback_cb' => false ) ); ?>
				</nav>
			<?php endif; ?>
		</div>

		<div class="ehc-footer__legal">
			<p>
				<?php echo ehc_opt_html( 'footer', 'copyright', array( '{year}' => wp_date( 'Y' ), '{site}' => get_bloginfo( 'name' ) ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in ehc_opt_html(). ?>
				<?php if ( ehc_opt( 'footer', 'credit' ) ) : ?><span aria-hidden="true">&nbsp;&nbsp;·&nbsp;&nbsp;</span><?php echo esc_html( ehc_opt( 'footer', 'credit' ) ); ?><?php endif; ?>
			</p>
			<?php $ehc_links = ehc_opt_lines( 'footer', 'links' ); ?>
			<?php if ( $ehc_links ) : ?>
				<ul class="ehc-footer__legal-links">
					<?php foreach ( $ehc_links as $ehc_row ) : if ( empty( $ehc_row[1] ) ) { continue; } ?>
						<li><a href="<?php echo esc_url( $ehc_row[1] ); ?>"<?php echo 0 !== strpos( $ehc_row[1], home_url() ) ? ' target="_blank" rel="noopener"' : ''; ?>><?php echo esc_html( $ehc_row[0] ); ?></a></li>
					<?php endforeach; ?>
				</ul>
			<?php endif; ?>
		</div>
	</div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
