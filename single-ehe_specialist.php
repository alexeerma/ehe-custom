<?php defined( 'ABSPATH' ) || exit; ?>
<?php get_header(); ?>
<?php while ( have_posts() ) : the_post(); ?>
	<section class="ehc-section ehc-section--paper">
		<div class="ehc-container ehc-profile">
			<figure class="ehc-profile__photo">
				<?php echo has_post_thumbnail() ? get_the_post_thumbnail( null, 'large', array( 'loading' => 'eager', 'fetchpriority' => 'high', 'sizes' => '(max-width: 720px) 100vw, 40vw' ) ) : '<span class="ehc-person__placeholder"></span>'; ?>
			</figure>
			<div class="ehc-profile__body">
				<?php $ehc_all = ehc_template_url( 'templates/page-specialists.php' ); ?>
				<?php if ( $ehc_all ) : ?><a class="ehc-back" href="<?php echo esc_url( $ehc_all ); ?>"><span aria-hidden="true">←</span> <?php echo esc_html( ehc_text( 'all_specialists' ) ); ?></a><?php endif; ?>
				<?php if ( ehc_meta( 'role' ) ) : ?><p class="ehc-eyebrow"><?php echo esc_html( ehc_meta( 'role' ) ); ?></p><?php endif; ?>
				<?php if ( ehc_meta( 'location' ) ) : ?><p class="ehc-person__place"><?php echo esc_html( ehc_meta( 'location' ) ); ?></p><?php endif; ?>
				<h1 class="ehc-profile__name"><?php the_title(); ?></h1>
				<span class="ehc-rule" aria-hidden="true"></span>
				<?php if ( ehc_meta( 'focus' ) ) : ?><p class="ehc-profile__focus"><?php echo esc_html( ehc_text( 'focus_label' ) . ' ' . ehc_meta( 'focus' ) ); ?></p><?php endif; ?>
				<?php ehc_booking_button( ehc_opt( 'general', 'header_button' ), 'ehc-button', ehc_meta( 'booking_url' ), get_the_title() ); ?>
				<div class="ehc-entry ehc-profile__entry"><?php the_content(); ?></div>
			</div>
		</div>
	</section>
<?php endwhile; ?>
<?php get_footer(); ?>
