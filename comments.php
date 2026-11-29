<?php defined( 'ABSPATH' ) || exit; ?>
<?php
if ( post_password_required() ) {
	return;
}
?>
<section id="comments" class="ehc-container ehc-section ehc-comments">
	<?php if ( have_comments() ) : ?>
		<h2 class="ehc-comments__title">
			<?php
			/* translators: %s: number of comments */
			printf( esc_html( _n( '%s kommentaar', '%s kommentaari', get_comments_number(), 'ehe-kliinik-custom' ) ), esc_html( number_format_i18n( get_comments_number() ) ) );
			?>
		</h2>
		<ol class="ehc-comments__list">
			<?php wp_list_comments( array( 'style' => 'ol', 'short_ping' => true, 'avatar_size' => 40 ) ); ?>
		</ol>
		<?php the_comments_pagination(); ?>
	<?php endif; ?>

	<?php if ( ! comments_open() && get_comments_number() ) : ?>
		<p><?php echo esc_html( ehc_text( 'comments_closed' ) ); ?></p>
	<?php endif; ?>

	<?php comment_form( array( 'class_submit' => 'ehc-button' ) ); ?>
</section>
