<?php defined( 'ABSPATH' ) || exit; ?>
<?php
/** Specialist card. Expects $args['post']. */
$ehc_p = $args['post'];
$ehc_url = get_permalink( $ehc_p );
?>
<li class="ehc-person">
	<a class="ehc-person__photo" href="<?php echo esc_url( $ehc_url ); ?>" tabindex="-1" aria-hidden="true">
		<?php echo has_post_thumbnail( $ehc_p ) ? get_the_post_thumbnail( $ehc_p, 'ehc-portrait', array( 'sizes' => '(max-width: 720px) 50vw, 25vw', 'alt' => '' ) ) : '<span class="ehc-person__placeholder"></span>'; ?>
	</a>
	<?php if ( ehc_meta( 'role', $ehc_p->ID ) ) : ?><p class="ehc-eyebrow ehc-person__role"><?php echo esc_html( ehc_meta( 'role', $ehc_p->ID ) ); ?></p><?php endif; ?>
	<?php if ( ehc_meta( 'location', $ehc_p->ID ) ) : ?><p class="ehc-person__place"><?php echo esc_html( ehc_meta( 'location', $ehc_p->ID ) ); ?></p><?php endif; ?>
	<h3 class="ehc-person__name"><a href="<?php echo esc_url( $ehc_url ); ?>"><?php echo esc_html( get_the_title( $ehc_p ) ); ?></a></h3>
	<?php if ( ehc_meta( 'focus', $ehc_p->ID ) ) : ?><p class="ehc-person__focus"><?php echo esc_html( ehc_text( 'focus_label' ) . ' ' . ehc_meta( 'focus', $ehc_p->ID ) ); ?></p><?php endif; ?>
	<a class="ehc-link" href="<?php echo esc_url( $ehc_url ); ?>"><?php echo esc_html( ehc_text( 'profile_link' ) ); ?> <span aria-hidden="true">→</span></a>
</li>
