<?php defined( 'ABSPATH' ) || exit; ?>
<?php get_header(); ?>
<?php while ( have_posts() ) : the_post(); ?>
	<?php ehc_page_hero(); ?>
	<section class="ehc-section ehc-section--paper">
		<article id="post-<?php the_ID(); ?>" <?php post_class( 'ehc-container' ); ?>>
			<?php if ( has_post_thumbnail() ) : ?>
				<figure class="ehc-article__media"><?php the_post_thumbnail( 'large', array( 'fetchpriority' => 'high', 'loading' => 'eager' ) ); ?></figure>
			<?php endif; ?>
			<div class="ehc-entry">
				<?php the_content(); wp_link_pages( array( 'before' => '<nav class="ehc-page-links">', 'after' => '</nav>' ) ); ?>
			</div>
		</article>
	</section>
	<?php if ( comments_open() || get_comments_number() ) { comments_template(); } ?>
<?php endwhile; ?>
<?php get_footer(); ?>
