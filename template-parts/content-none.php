<?php defined( 'ABSPATH' ) || exit; ?>
<div class="ehc-entry">
	<p><?php echo esc_html( ehc_text( is_search() ? 'search_empty' : 'empty_text' ) ); ?></p>
	<?php if ( is_search() ) { get_search_form(); } ?>
</div>
