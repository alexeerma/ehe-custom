<?php defined( 'ABSPATH' ) || exit; ?>
<?php
/** Horizontal, scroll-snapping article row. $args['posts']. Buttons are added only when JS runs. */
global $post;
?>
<div class="ehc-carousel" data-ehc-carousel>
	<button class="ehc-carousel__btn ehc-carousel__btn--prev" type="button" data-dir="-1" aria-label="<?php echo esc_attr( ehc_text( 'prev' ) ); ?>" hidden>
		<svg width="16" height="28" viewBox="0 0 16 28" aria-hidden="true"><path d="M14 2 2 14l12 12" fill="none" stroke="currentColor" stroke-width="1.5"/></svg>
	</button>
	<div class="ehc-carousel__track" tabindex="0">
		<?php
		foreach ( $args['posts'] as $post ) : // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited -- standard loop setup.
			setup_postdata( $post );
			get_template_part( 'template-parts/post-card' );
		endforeach;
		wp_reset_postdata();
		?>
	</div>
	<button class="ehc-carousel__btn ehc-carousel__btn--next" type="button" data-dir="1" aria-label="<?php echo esc_attr( ehc_text( 'next' ) ); ?>" hidden>
		<svg width="16" height="28" viewBox="0 0 16 28" aria-hidden="true"><path d="m2 2 12 12L2 26" fill="none" stroke="currentColor" stroke-width="1.5"/></svg>
	</button>
</div>
