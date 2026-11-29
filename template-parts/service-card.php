<?php defined( 'ABSPATH' ) || exit; ?>
<?php
/**
 * Service card. $args['post'], $args['full'] (true = Teenused page with full text + price rows).
 */
$ehc_p    = $args['post'];
$ehc_full = ! empty( $args['full'] );
$ehc_rows = ehc_meta( 'rows', $ehc_p->ID );
// Home cards jump to the card on the Teenused page (design note); fall back to the service page.
$ehc_list = ehc_template_url( 'templates/page-services.php' );
$ehc_url  = ( ! $ehc_full && $ehc_list ) ? $ehc_list . '#' . $ehc_p->post_name : get_permalink( $ehc_p );
?>
<li class="ehc-service<?php echo $ehc_full ? ' ehc-service--full' : ''; ?>"<?php echo $ehc_full ? ' id="' . esc_attr( $ehc_p->post_name ) . '"' : ''; ?>>
	<span class="ehc-service__mark" aria-hidden="true"></span>
	<h3 class="ehc-service__title"><a href="<?php echo esc_url( $ehc_url ); ?>"><?php echo esc_html( get_the_title( $ehc_p ) ); ?></a></h3>
	<?php if ( has_excerpt( $ehc_p ) ) : ?><p class="ehc-service__text"><?php echo esc_html( get_the_excerpt( $ehc_p ) ); ?></p><?php endif; ?>

	<?php if ( $ehc_full ) : ?>
		<?php if ( $ehc_rows ) : ?>
			<table class="ehc-prices">
				<?php foreach ( $ehc_rows as $ehc_row ) : ?>
					<tr>
						<th scope="row"><?php echo esc_html( $ehc_row['name'] ); ?></th>
						<td class="ehc-prices__time"><?php echo esc_html( $ehc_row['duration'] ); ?></td>
						<td class="ehc-prices__price"><?php echo esc_html( $ehc_row['price'] ? $ehc_row['price'] : ehc_text( 'price_tbd' ) ); ?></td>
					</tr>
				<?php endforeach; ?>
			</table>
		<?php endif; ?>
	<?php else : ?>
		<p class="ehc-service__foot">
			<span><?php echo esc_html( ehc_meta( 'from_price', $ehc_p->ID ) ? ehc_meta( 'from_price', $ehc_p->ID ) : ehc_text( 'price_tbd' ) ); ?></span>
			<a class="ehc-link" href="<?php echo esc_url( $ehc_url ); ?>"><?php echo esc_html( ehc_text( 'more' ) ); ?> <span aria-hidden="true">→</span></a>
		</p>
	<?php endif; ?>
</li>
