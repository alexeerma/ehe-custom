<?php defined( 'ABSPATH' ) || exit; ?>
<?php get_header(); ?>
<?php while ( have_posts() ) : the_post(); $ehc_rows = ehc_meta( 'rows' ); ?>
	<?php ehc_page_hero(); ?>
	<section class="ehc-section ehc-section--paper">
		<div class="ehc-container ehc-narrow">
			<?php $ehc_all = ehc_template_url( 'templates/page-services.php' ); ?>
			<?php if ( $ehc_all ) : ?><a class="ehc-back" href="<?php echo esc_url( $ehc_all ); ?>"><span aria-hidden="true">←</span> <?php echo esc_html( ehc_text( 'all_services' ) ); ?></a><?php endif; ?>
			<div class="ehc-entry"><?php the_content(); ?></div>
			<?php if ( $ehc_rows ) : ?>
				<table class="ehc-prices ehc-prices--page">
					<?php foreach ( $ehc_rows as $ehc_row ) : ?>
						<tr><th scope="row"><?php echo esc_html( $ehc_row['name'] ); ?></th><td class="ehc-prices__time"><?php echo esc_html( $ehc_row['duration'] ); ?></td><td class="ehc-prices__price"><?php echo esc_html( $ehc_row['price'] ? $ehc_row['price'] : ehc_text( 'price_tbd' ) ); ?></td></tr>
					<?php endforeach; ?>
				</table>
			<?php endif; ?>
			<p><?php ehc_booking_button( ehc_opt( 'general', 'header_button' ) ); ?></p>
		</div>
	</section>
<?php endwhile; ?>
<?php get_footer(); ?>
