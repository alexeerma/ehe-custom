<?php defined( 'ABSPATH' ) || exit; ?>
<?php
/* Template Name: Spetsialistid */
get_header();
while ( have_posts() ) : the_post(); ehc_page_hero(); endwhile;
$ehc_team = ehc_specialists();
?>
<section class="ehc-section ehc-section--paper">
	<div class="ehc-container">
		<?php if ( $ehc_team ) : ?>
			<ul class="ehc-people">
				<?php foreach ( $ehc_team as $ehc_p ) { get_template_part( 'template-parts/specialist-card', null, array( 'post' => $ehc_p ) ); } ?>
			</ul>
		<?php else : ?>
			<p><?php echo esc_html( ehc_text( 'empty_text' ) ); ?></p>
		<?php endif; ?>
	</div>
</section>
<?php get_footer(); ?>
