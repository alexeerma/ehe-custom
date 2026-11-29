<?php defined( 'ABSPATH' ) || exit; ?>
<?php $ehc_cat = ehc_primary_category(); ?>
<article <?php post_class( 'ehc-post-card' ); ?>>
	<a class="ehc-post-card__media" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
		<?php echo has_post_thumbnail() ? get_the_post_thumbnail( null, 'ehc-card', array( 'sizes' => '(max-width: 720px) 85vw, 33vw', 'alt' => '' ) ) : '<span class="ehc-post-card__placeholder"></span>'; ?>
	</a>
	<?php if ( $ehc_cat ) : ?><p class="ehc-eyebrow"><?php echo esc_html( $ehc_cat ); ?></p><?php endif; ?>
	<h3 class="ehc-post-card__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
	<p class="ehc-post-card__meta"><?php echo ehc_byline(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in helper. ?></p>
</article>
