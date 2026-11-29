<?php defined( 'ABSPATH' ) || exit; ?>
<?php
/* Template Name: Kontakt */
get_header();
while ( have_posts() ) : the_post(); ehc_page_hero(); endwhile;
$ehc_groups = ehc_opt( 'contact', 'groups' );
?>
<section class="ehc-section ehc-section--paper">
	<div class="ehc-container ehc-stack">
		<?php get_template_part( 'template-parts/places', null, array( 'boxed' => true ) ); ?>
		<?php if ( $ehc_groups ) : ?>
			<ul class="ehc-columns ehc-columns--contact">
				<?php foreach ( $ehc_groups as $ehc_g ) : ?>
					<li><h3><?php echo esc_html( $ehc_g['title'] ); ?></h3><p><?php echo ehc_lines_html( $ehc_g['lines'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in helper. ?></p></li>
				<?php endforeach; ?>
			</ul>
		<?php endif; ?>
		<?php ehc_contact_form(); ?>
	</div>
</section>
<?php get_footer(); ?>
