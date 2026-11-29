<?php defined( 'ABSPATH' ) || exit; ?>
<?php
/** Image + text block from Teema seaded → EHE kliinik. $args['button'] shows the link to the About page. */
$ehc_heading = ehc_opt( 'about', 'heading' );
$ehc_text    = ehc_opt( 'about', 'text' );
if ( ! $ehc_heading && ! $ehc_text ) {
	return;
}
$ehc_image  = ehc_opt( 'about', 'image' );
$ehc_points = ehc_opt( 'about', 'points' );
$ehc_about  = ehc_template_url( 'templates/page-about.php' );
?>
<div class="ehc-split<?php echo $ehc_image ? '' : ' ehc-split--text'; ?>">
	<?php if ( $ehc_image ) : ?>
		<figure class="ehc-split__media"><?php echo wp_get_attachment_image( $ehc_image, 'large', false, array( 'sizes' => '(max-width: 720px) 100vw, 40vw' ) ); ?></figure>
	<?php endif; ?>
	<div class="ehc-split__body">
		<?php ehc_section_head( ehc_opt( 'about', 'eyebrow' ), $ehc_heading, $ehc_text ); ?>
		<?php if ( $ehc_points ) : ?>
			<ul class="ehc-points">
				<?php foreach ( $ehc_points as $ehc_pt ) : ?>
					<li><strong><?php echo esc_html( $ehc_pt['title'] ); ?></strong><?php if ( $ehc_pt['text'] ) : ?><span><?php echo esc_html( $ehc_pt['text'] ); ?></span><?php endif; ?></li>
				<?php endforeach; ?>
			</ul>
		<?php endif; ?>
		<?php if ( ! empty( $args['button'] ) && $ehc_about && ehc_opt( 'about', 'button' ) ) : ?>
			<a class="ehc-button ehc-button--outline" href="<?php echo esc_url( $ehc_about ); ?>"><?php echo esc_html( ehc_opt( 'about', 'button' ) ); ?></a>
		<?php endif; ?>
	</div>
</div>
