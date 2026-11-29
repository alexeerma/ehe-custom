<?php defined( 'ABSPATH' ) || exit; ?>
<?php
/**
 * "Millega saame aidata?" topic pills + one popup per topic (Teema seaded → Avaleht → Teemad).
 * $args['class'] = section background modifier. Without JS a pill is a plain link to the Teenused page.
 */
$ehc_topics = ehc_opt( 'home', 'help_topics' );
if ( ! $ehc_topics ) {
	return;
}
$ehc_list = ehc_template_url( 'templates/page-services.php' );

// Service title (lowercase) → anchor on the Teenused page, so popup rows can link to the right card.
$ehc_service_urls = array();
foreach ( ehc_services() as $ehc_s ) {
	$ehc_service_urls[ mb_strtolower( get_the_title( $ehc_s ) ) ] = $ehc_list ? $ehc_list . '#' . $ehc_s->post_name : get_permalink( $ehc_s );
}
$ehc_dialogs = array();
?>
<section class="ehc-section <?php echo esc_attr( $args['class'] ?? 'ehc-section--sand' ); ?> ehc-help">
	<div class="ehc-container">
		<?php ehc_section_head( '', ehc_opt( 'home', 'help_heading' ), ehc_opt( 'home', 'help_text' ), 'center ehc-head--rule' ); ?>
		<ul class="ehc-chips">
			<?php
			foreach ( $ehc_topics as $ehc_i => $ehc_topic ) :
				if ( '' === $ehc_topic['name'] ) {
					continue;
				}
				$ehc_rows = ehc_split_lines( $ehc_topic['services'] );
				$ehc_id   = 'ehc-help-' . $ehc_i;
				if ( $ehc_rows ) {
					$ehc_dialogs[] = array( $ehc_id, $ehc_topic, $ehc_rows );
				}
				?>
				<li>
					<a class="ehc-chip" href="<?php echo esc_url( $ehc_list ? $ehc_list : home_url( '/' ) ); ?>"<?php echo $ehc_rows ? ' data-ehc-dialog="' . esc_attr( $ehc_id ) . '" aria-haspopup="dialog"' : ''; ?>><?php echo esc_html( $ehc_topic['name'] ); ?></a>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>

<?php foreach ( $ehc_dialogs as list( $ehc_id, $ehc_topic, $ehc_rows ) ) : ?>
	<dialog class="ehc-help-dialog" id="<?php echo esc_attr( $ehc_id ); ?>" aria-labelledby="<?php echo esc_attr( $ehc_id ); ?>-title">
	<div class="ehc-help-dialog__panel">
		<div class="ehc-help-dialog__head">
			<p class="ehc-eyebrow ehc-help-dialog__eyebrow"><?php echo esc_html( ehc_text( 'help_eyebrow' ) ); ?></p>
			<button type="button" class="ehc-help-dialog__close" data-ehc-dialog-close><?php echo esc_html( ehc_text( 'close' ) ); ?> <svg width="18" height="18" viewBox="0 0 18 18" aria-hidden="true"><path d="M3 3l12 12M15 3 3 15" stroke="currentColor" stroke-width="1.5"/></svg></button>
		</div>
		<h2 class="ehc-help-dialog__title" id="<?php echo esc_attr( $ehc_id ); ?>-title"><?php echo esc_html( $ehc_topic['name'] ); ?></h2>
		<span class="ehc-rule" aria-hidden="true"></span>
		<?php $ehc_intro = $ehc_topic['intro'] ? $ehc_topic['intro'] : ehc_opt( 'home', 'help_popup_intro' ); ?>
		<?php if ( $ehc_intro ) : ?><p class="ehc-help-dialog__intro"><?php echo nl2br( esc_html( $ehc_intro ) ); ?></p><?php endif; ?>
		<ul class="ehc-help-dialog__list">
			<?php foreach ( $ehc_rows as $ehc_row ) : $ehc_url = $ehc_service_urls[ mb_strtolower( $ehc_row[0] ) ] ?? ''; ?>
				<li>
					<?php echo $ehc_url ? '<a class="ehc-help-dialog__item" href="' . esc_url( $ehc_url ) . '">' : '<div class="ehc-help-dialog__item">'; ?>
						<span class="ehc-help-dialog__name"><?php echo esc_html( $ehc_row[0] ); ?></span>
						<?php if ( ! empty( $ehc_row[1] ) ) : ?><span class="ehc-help-dialog__desc"><?php echo esc_html( $ehc_row[1] ); ?></span><?php endif; ?>
						<?php if ( $ehc_url ) : ?><svg class="ehc-help-dialog__arrow" width="22" height="22" viewBox="0 0 22 22" aria-hidden="true"><path d="M3 11h15M12 5l6 6-6 6" fill="none" stroke="currentColor" stroke-width="1.5"/></svg><?php endif; ?>
					<?php echo $ehc_url ? '</a>' : '</div>'; ?>
				</li>
			<?php endforeach; ?>
		</ul>
		<?php ehc_booking_button( ehc_opt( 'general', 'header_button' ), 'ehc-button ehc-button--lg' ); ?>
	</div>
	</dialog>
<?php endforeach; ?>
