<?php defined( 'ABSPATH' ) || exit; ?>
<?php
/* Fallback for archives and search results. */
get_header();
?>
<section class="ehc-page-hero">
	<div class="ehc-container">
		<h1 class="ehc-page-hero__title">
			<?php
			if ( is_search() ) {
				echo ehc_text_html( 'search_title', array( '{query}' => get_search_query() ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in ehc_text_html().
			} else {
				echo esc_html( wp_strip_all_tags( get_the_archive_title() ) );
			}
			?>
		</h1>
		<span class="ehc-rule" aria-hidden="true"></span>
		<?php the_archive_description( '<div class="ehc-page-hero__intro">', '</div>' ); ?>
	</div>
</section>
<section class="ehc-section ehc-section--paper">
	<div class="ehc-container">
		<?php if ( have_posts() ) : ?>
			<div class="ehc-post-grid">
				<?php while ( have_posts() ) : the_post(); get_template_part( 'template-parts/post-card' ); endwhile; ?>
			</div>
			<?php ehc_pagination(); ?>
		<?php else : ?>
			<?php get_template_part( 'template-parts/content', 'none' ); ?>
		<?php endif; ?>
	</div>
</section>
<?php get_footer(); ?>
