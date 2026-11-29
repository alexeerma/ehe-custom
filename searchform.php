<?php defined( 'ABSPATH' ) || exit; ?>
<?php $ehc_search_id = wp_unique_id( 'ehc-search-' ); ?>
<form role="search" method="get" class="ehc-search" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label class="screen-reader-text" for="<?php echo esc_attr( $ehc_search_id ); ?>"><?php echo esc_html( ehc_text( 'search_button' ) ); ?></label>
	<input id="<?php echo esc_attr( $ehc_search_id ); ?>" class="ehc-search__input" type="search" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="<?php echo esc_attr( ehc_text( 'search_hint' ) ); ?>">
	<button class="ehc-button" type="submit"><?php echo esc_html( ehc_text( 'search_button' ) ); ?></button>
</form>
