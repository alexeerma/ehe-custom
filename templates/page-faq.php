<?php defined( 'ABSPATH' ) || exit; ?>
<?php
/* Template Name: Oluline info (KKK) */
get_header();
while ( have_posts() ) : the_post(); ehc_page_hero(); endwhile;
$ehc_items = ehc_opt( 'faq', 'items' );
?>
<section class="ehc-section ehc-section--paper">
	<div class="ehc-container">
		<?php if ( $ehc_items ) : ?>
			<div class="ehc-faq">
				<?php foreach ( $ehc_items as $ehc_i => $ehc_item ) : ?>
					<details class="ehc-faq__item"<?php echo 0 === $ehc_i ? ' open' : ''; ?>>
						<summary><?php echo esc_html( $ehc_item['q'] ); ?></summary>
						<div class="ehc-faq__answer"><?php echo wpautop( esc_html( $ehc_item['a'] ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped before wpautop. ?></div>
					</details>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
		<?php if ( '' !== trim( get_post_field( 'post_content', get_queried_object_id() ) ) ) : ?>
			<div class="ehc-entry ehc-section-gap"><?php echo apply_filters( 'the_content', get_post_field( 'post_content', get_queried_object_id() ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- core content filter. ?></div>
		<?php endif; ?>
	</div>
</section>
<?php get_footer(); ?>
