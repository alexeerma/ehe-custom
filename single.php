<?php defined( 'ABSPATH' ) || exit; ?>
<?php get_header(); ?>
<?php while ( have_posts() ) : the_post(); $ehc_cat = ehc_primary_category(); ?>
	<article id="post-<?php the_ID(); ?>" <?php post_class( 'ehc-section ehc-section--paper ehc-article' ); ?>>
		<header class="ehc-container ehc-article__head">
			<?php if ( ehc_posts_page_url() ) : ?><a class="ehc-back" href="<?php echo esc_url( ehc_posts_page_url() ); ?>"><span aria-hidden="true">←</span> <?php echo esc_html( ehc_text( 'all_articles' ) ); ?></a><?php endif; ?>
			<?php if ( $ehc_cat ) : ?><p class="ehc-eyebrow"><?php echo esc_html( $ehc_cat ); ?></p><?php endif; ?>
			<h1 class="ehc-article__title"><?php the_title(); ?></h1>
			<p class="ehc-article__meta"><?php echo ehc_byline( true ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in helper. ?></p>
		</header>
		<?php if ( has_post_thumbnail() ) : ?>
			<figure class="ehc-article__media"><?php the_post_thumbnail( 'large', array( 'fetchpriority' => 'high', 'loading' => 'eager', 'sizes' => '(max-width: 720px) 100vw, 680px' ) ); ?></figure>
		<?php endif; ?>
		<div class="ehc-article__body">
			<?php if ( has_excerpt() ) : ?><p class="ehc-article__lead"><?php echo esc_html( get_the_excerpt() ); ?></p><?php endif; ?>
			<div class="ehc-entry"><?php the_content(); ?></div>
			<?php if ( ehc_opt( 'booking', 'url' ) ) : ?>
				<aside class="ehc-article__cta">
					<p><?php echo esc_html( ehc_text( 'article_cta' ) ); ?></p>
					<?php ehc_booking_button( ehc_opt( 'general', 'header_button' ) ); ?>
				</aside>
			<?php endif; ?>
		</div>
	</article>
	<?php if ( comments_open() || get_comments_number() ) { comments_template(); } ?>
<?php endwhile; ?>
<?php get_footer(); ?>
