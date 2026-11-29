<?php defined( 'ABSPATH' ) || exit; ?>
<?php
/* Template Name: Teenused */
get_header();
while ( have_posts() ) : the_post(); ehc_page_hero(); endwhile;
$ehc_services = ehc_services();
?>
<section class="ehc-section ehc-section--paper">
	<div class="ehc-container">
		<?php if ( $ehc_services ) : ?>
			<ul class="ehc-services ehc-services--full">
				<?php foreach ( $ehc_services as $ehc_p ) { get_template_part( 'template-parts/service-card', null, array( 'post' => $ehc_p, 'full' => true ) ); } ?>
			</ul>
		<?php endif; ?>
		<?php if ( ehc_opt( 'home', 'services_note' ) ) : ?><p class="ehc-note"><?php echo esc_html( ehc_opt( 'home', 'services_note' ) ); ?></p><?php endif; ?>
		<?php if ( '' !== trim( get_post_field( 'post_content', get_queried_object_id() ) ) ) : ?>
			<div class="ehc-entry ehc-section-gap"><?php echo apply_filters( 'the_content', get_post_field( 'post_content', get_queried_object_id() ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- core content filter. ?></div>
		<?php endif; ?>
	</div>
</section>
<?php get_template_part( 'template-parts/help', null, array( 'class' => 'ehc-section--paper' ) ); ?>
<?php get_footer(); ?>
