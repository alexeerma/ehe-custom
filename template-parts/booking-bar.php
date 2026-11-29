<?php defined( 'ABSPATH' ) || exit; ?>
<?php
$ehc_title = ehc_opt( 'booking', 'bar_title' );
$ehc_text  = ehc_opt( 'booking', 'bar_text' );
if ( ! $ehc_title && ! $ehc_text ) {
	return;
}
?>
<section class="ehc-booking-bar">
	<div class="ehc-container ehc-booking-bar__inner">
		<p class="ehc-booking-bar__title">
			<svg width="18" height="18" viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.6"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M3 10h18M8 3v4M16 3v4"/></svg>
			<?php echo esc_html( $ehc_title ); ?>
		</p>
		<?php if ( $ehc_text ) : ?><p class="ehc-booking-bar__text"><?php echo esc_html( $ehc_text ); ?></p><?php endif; ?>
		<?php ehc_booking_button( ehc_opt( 'booking', 'bar_button' ), 'ehc-button ehc-button--gold' ); ?>
	</div>
</section>
