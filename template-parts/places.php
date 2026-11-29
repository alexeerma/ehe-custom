<?php defined( 'ABSPATH' ) || exit; ?>
<?php
/** Location cards from Teema seaded → Kontakt. $args['boxed'] adds the card frame (contact page). */
$ehc_places = ehc_opt( 'contact', 'places' );
if ( ! $ehc_places ) {
	return;
}
?>
<ul class="ehc-places<?php echo ! empty( $args['boxed'] ) ? ' ehc-places--boxed' : ''; ?>">
	<?php foreach ( $ehc_places as $ehc_place ) : ?>
		<li class="ehc-place">
			<div class="ehc-place__map">
				<?php if ( $ehc_place['map_img'] ) : ?>
					<?php echo wp_get_attachment_image( $ehc_place['map_img'], 'ehc-card', false, array( 'alt' => '' ) ); ?>
				<?php else : ?>
					<svg viewBox="0 0 24 24" width="40" height="40" aria-hidden="true"><path fill="currentColor" d="M12 2a7 7 0 0 0-7 7c0 5.2 7 13 7 13s7-7.8 7-13a7 7 0 0 0-7-7Zm0 9.5A2.5 2.5 0 1 1 12 6.5a2.5 2.5 0 0 1 0 5Z"/></svg>
				<?php endif; ?>
			</div>
			<?php if ( $ehc_place['city'] ) : ?><h3 class="ehc-place__city"><?php echo esc_html( $ehc_place['city'] ); ?></h3><?php endif; ?>
			<?php if ( $ehc_place['address'] ) : ?><p class="ehc-place__address"><?php echo nl2br( esc_html( $ehc_place['address'] ) ); ?></p><?php endif; ?>
			<?php if ( $ehc_place['map_url'] ) : ?>
				<a class="ehc-link" href="<?php echo esc_url( $ehc_place['map_url'] ); ?>" target="_blank" rel="noopener"><?php echo esc_html( ehc_text( 'map_link' ) ); ?> <span aria-hidden="true">→</span></a>
			<?php endif; ?>
		</li>
	<?php endforeach; ?>
</ul>
