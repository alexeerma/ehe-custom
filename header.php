<?php defined( 'ABSPATH' ) || exit; ?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="ehc-skip-link" href="#ehc-main"><?php echo esc_html( ehc_text( 'skip_link' ) ); ?></a>
<header class="ehc-header<?php echo is_front_page() ? ' ehc-header--overlay' : ''; ?>" data-ehc-header>
	<div class="ehc-topbar">
		<div class="ehc-container ehc-topbar__inner">
			<p class="ehc-topbar__info">
				<?php
				$ehc_bits = array_filter( array( esc_html( ehc_opt( 'general', 'topbar_places' ) ), ehc_opt( 'contact', 'phone' ) ? ehc_contact_value( ehc_opt( 'contact', 'phone' ) ) : '', ehc_opt( 'contact', 'email' ) ? ehc_contact_value( ehc_opt( 'contact', 'email' ) ) : '' ) );
				echo '<span>' . implode( '</span><span>', $ehc_bits ) . '</span>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- parts escaped above.
				?>
			</p>
			<?php ehc_language_switcher(); ?>
		</div>
	</div>
	<div class="ehc-container ehc-header__inner">
		<?php ehc_logo(); // Front page: the hero logo flies into this slot on scroll (main.js). ?>
		<?php if ( has_nav_menu( 'primary' ) ) : ?>
			<button class="ehc-nav-toggle" type="button" aria-expanded="false" aria-controls="ehc-nav"><?php echo esc_html( ehc_text( 'menu_label' ) ); ?></button>
			<nav id="ehc-nav" class="ehc-nav" aria-label="<?php esc_attr_e( 'Peamenüü', 'ehe-kliinik-custom' ); ?>">
				<?php wp_nav_menu( array( 'theme_location' => 'primary', 'container' => false, 'menu_class' => 'ehc-nav__list', 'depth' => 2, 'fallback_cb' => false ) ); ?>
			</nav>
		<?php endif; ?>
		<?php ehc_booking_button( ehc_opt( 'general', 'header_button' ), 'ehc-button ehc-header__cta' ); ?>
	</div>
</header>
<main id="ehc-main" class="ehc-main">
