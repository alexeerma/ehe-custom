<?php
defined( 'ABSPATH' ) || exit;

// Keep in sync with style.css "Version". Used for asset cache busting.
define( 'EHC_VERSION', '1.3.4' );
define( 'EHC_DIR', get_template_directory() );
define( 'EHC_URI', get_template_directory_uri() );

require EHC_DIR . '/inc/setup.php';
require EHC_DIR . '/inc/performance.php';

// Content, settings, booking and the contact form live in the EHE Core plugin.
if ( ! defined( 'EHE_CORE_VERSION' ) ) {
	add_action( 'admin_notices', function () {
		echo '<div class="notice notice-error"><p>' . esc_html__( 'EHE Kliinik teema vajab pluginat "EHE Core". Aktiveeri see menüüs Pluginad.', 'ehe-kliinik-custom' ) . '</p></div>';
	} );
	add_filter( 'template_include', function () {
		return EHC_DIR . '/inc/missing-core.php';
	} );
	return;
}

require EHC_DIR . '/inc/template-tags.php';
