<?php defined( 'ABSPATH' ) || exit; ?>
<?php
/* Template Name: EHE kliinik */
get_header();
while ( have_posts() ) : the_post(); ehc_page_hero(); endwhile;
$ehc_values = ehc_opt( 'about', 'values' );
$ehc_steps  = ehc_opt( 'about', 'steps' );
?>
<section class="ehc-section ehc-section--paper">
	<div class="ehc-container ehc-stack">
		<?php get_template_part( 'template-parts/about-block' ); ?>

		<?php if ( ehc_opt( 'about', 'approach_heading' ) || ehc_opt( 'about', 'approach_lead' ) ) : ?>
			<div class="ehc-block">
				<?php ehc_section_head( ehc_opt( 'about', 'approach_eyebrow' ), ehc_opt( 'about', 'approach_heading' ), '', 'rule' ); ?>
				<?php if ( ehc_opt( 'about', 'approach_lead' ) ) : ?><p class="ehc-lead"><?php echo nl2br( esc_html( ehc_opt( 'about', 'approach_lead' ) ) ); ?></p><?php endif; ?>
				<?php if ( ehc_opt( 'about', 'approach_text' ) ) : ?><p class="ehc-muted-text"><?php echo nl2br( esc_html( ehc_opt( 'about', 'approach_text' ) ) ); ?></p><?php endif; ?>
			</div>
		<?php endif; ?>

		<?php if ( $ehc_values ) : ?>
			<div class="ehc-block">
				<?php ehc_section_head( ehc_opt( 'about', 'values_eyebrow' ), ehc_opt( 'about', 'values_heading' ), '', 'rule' ); ?>
				<ul class="ehc-columns">
					<?php foreach ( $ehc_values as $ehc_v ) : ?><li><h3><?php echo esc_html( $ehc_v['title'] ); ?></h3><p><?php echo nl2br( esc_html( $ehc_v['text'] ) ); ?></p></li><?php endforeach; ?>
				</ul>
			</div>
		<?php endif; ?>

		<?php if ( $ehc_steps ) : ?>
			<div class="ehc-block">
				<?php ehc_section_head( ehc_opt( 'about', 'steps_eyebrow' ), ehc_opt( 'about', 'steps_heading' ), '', 'rule' ); ?>
				<ol class="ehc-columns ehc-columns--steps">
					<?php foreach ( $ehc_steps as $ehc_s ) : ?><li><h3><?php echo esc_html( $ehc_s['title'] ); ?></h3><p><?php echo nl2br( esc_html( $ehc_s['text'] ) ); ?></p></li><?php endforeach; ?>
				</ol>
			</div>
		<?php endif; ?>

		<?php if ( ehc_opt( 'contact', 'places' ) ) : ?>
			<div class="ehc-block">
				<?php ehc_section_head( ehc_opt( 'about', 'places_eyebrow' ), ehc_opt( 'about', 'places_heading' ), '', 'rule' ); ?>
				<?php get_template_part( 'template-parts/places' ); ?>
			</div>
		<?php endif; ?>

		<?php if ( '' !== trim( get_post_field( 'post_content', get_queried_object_id() ) ) ) : ?>
			<div class="ehc-entry"><?php echo apply_filters( 'the_content', get_post_field( 'post_content', get_queried_object_id() ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- core content filter. ?></div>
		<?php endif; ?>
	</div>
</section>
<?php get_footer(); ?>
