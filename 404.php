<?php defined( 'ABSPATH' ) || exit; ?>
<?php get_header(); ?>
<section class="ehc-page-hero">
	<div class="ehc-container">
		<h1 class="ehc-page-hero__title"><?php echo esc_html( ehc_text( 'notfound_title' ) ); ?></h1>
		<span class="ehc-rule" aria-hidden="true"></span>
		<?php if ( ehc_text( 'notfound_text' ) ) : ?><p class="ehc-page-hero__intro"><?php echo nl2br( esc_html( ehc_text( 'notfound_text' ) ) ); ?></p><?php endif; ?>
	</div>
</section>
<section class="ehc-section ehc-section--paper">
	<div class="ehc-container">
		<?php get_search_form(); ?>
		<?php if ( ehc_text( 'notfound_button' ) ) : ?>
			<p class="ehc-section-gap"><a class="ehc-button" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php echo esc_html( ehc_text( 'notfound_button' ) ); ?></a></p>
		<?php endif; ?>
	</div>
</section>
<?php get_footer(); ?>
