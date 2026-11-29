<?php defined( 'ABSPATH' ) || exit; ?>
<?php
/* Posts page (Teadmised). */
get_header();
$ehc_page = (int) get_option( 'page_for_posts' );
if ( $ehc_page ) {
	ehc_page_hero( $ehc_page );
}
?>
<section class="ehc-section ehc-section--paper">
	<div class="ehc-container">
		<?php if ( have_posts() ) : ?>
			<div class="ehc-post-grid">
				<?php while ( have_posts() ) : the_post(); get_template_part( 'template-parts/post-card' ); endwhile; ?>
			</div>
			<?php ehc_pagination(); ?>
		<?php else : ?>
			<p><?php echo esc_html( ehc_text( 'empty_text' ) ); ?></p>
		<?php endif; ?>
	</div>
</section>
<?php get_footer(); ?>
