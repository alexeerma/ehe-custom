<?php
defined( 'ABSPATH' ) || exit;

function ehc_posted_on() {
	printf( '<time class="ehc-meta__date" datetime="%1$s">%2$s</time>', esc_attr( get_the_date( DATE_W3C ) ), esc_html( get_the_date() ) );
}

function ehc_pagination() {
	the_posts_pagination( array(
		'mid_size'           => 1,
		'prev_text'          => esc_html( ehc_text( 'prev' ) ),
		'next_text'          => esc_html( ehc_text( 'next' ) ),
		'screen_reader_text' => __( 'Postituste navigeerimine', 'ehe-kliinik-custom' ),
		'class'              => 'ehc-pagination',
	) );
}

/** Eyebrow + heading + optional intro. */
function ehc_section_head( $eyebrow, $heading, $intro = '', $modifier = '' ) {
	if ( ! $eyebrow && ! $heading && ! $intro ) {
		return;
	}
	echo '<header class="ehc-head' . ( $modifier ? ' ehc-head--' . esc_attr( $modifier ) : '' ) . '">';
	if ( $eyebrow ) {
		echo '<p class="ehc-eyebrow">' . esc_html( $eyebrow ) . '</p>';
	}
	if ( $heading ) {
		echo '<h2 class="ehc-head__title">' . esc_html( $heading ) . '</h2>';
	}
	if ( $intro ) {
		echo '<p class="ehc-head__intro">' . nl2br( esc_html( $intro ) ) . '</p>';
	}
	echo '</header>';
}

/** Beige page header band: page title as eyebrow, meta heading as H1, meta intro. */
function ehc_page_hero( $post_id = 0 ) {
	$post_id = $post_id ? $post_id : get_queried_object_id();
	$title   = get_the_title( $post_id );
	$heading = 'page' === get_post_type( $post_id ) ? ehc_meta( 'heading', $post_id ) : '';
	$intro   = 'page' === get_post_type( $post_id ) ? ehc_meta( 'intro', $post_id ) : get_the_excerpt( $post_id );
	?>
	<section class="ehc-page-hero">
		<div class="ehc-container">
			<p class="ehc-eyebrow"><?php echo esc_html( $title ); ?></p>
			<h1 class="ehc-page-hero__title"><?php echo esc_html( $heading ? $heading : $title ); ?></h1>
			<span class="ehc-rule" aria-hidden="true"></span>
			<?php if ( $intro ) : ?><p class="ehc-page-hero__intro"><?php echo nl2br( esc_html( $intro ) ); ?></p><?php endif; ?>
		</div>
	</section>
	<?php
}

/** mailto:/tel: href derived from the value itself, or '' when it is neither. */
function ehc_contact_href( $value ) {
	$value = trim( (string) $value );
	if ( is_email( $value ) ) {
		return 'mailto:' . $value;
	}
	if ( preg_match( '/^\+?[\d\s().-]{6,}$/', $value ) ) {
		return 'tel:' . preg_replace( '/[^\d+]/', '', $value );
	}
	return '';
}

/** A value as a mailto/tel link when it is an email or phone, else escaped text. */
function ehc_contact_value( $value ) {
	$href = ehc_contact_href( $value );
	return $href ? '<a href="' . esc_url( $href, array( 'mailto', 'tel' ) ) . '">' . esc_html( $value ) . '</a>' : esc_html( $value );
}

/** Multi-line text where each line is auto-linked if it is an email/phone. */
function ehc_lines_html( $text ) {
	$out = array();
	foreach ( preg_split( '/\R/', trim( (string) $text ) ) as $line ) {
		if ( '' !== trim( $line ) ) {
			$out[] = ehc_contact_value( trim( $line ) );
		}
	}
	return implode( '<br>', $out );
}

function ehc_reading_minutes( $post_id = 0 ) {
	$words = str_word_count( wp_strip_all_tags( get_post_field( 'post_content', $post_id ? $post_id : get_the_ID() ) ) );
	return max( 1, (int) ceil( $words / 200 ) );
}

/** "Name · Role · N min" byline for articles. */
function ehc_byline( $long = false, $post_id = 0 ) {
	$post_id = $post_id ? $post_id : get_the_ID();
	$spec    = ehc_meta( 'specialist', $post_id );
	$spec    = ( $spec && 'publish' === get_post_status( $spec ) ) ? $spec : 0; // never show drafts/private specialists
	$parts   = array( $spec ? get_the_title( $spec ) : get_the_author_meta( 'display_name', get_post_field( 'post_author', $post_id ) ) );
	if ( $long && $spec && ehc_meta( 'role', $spec ) ) {
		$parts[] = ehc_meta( 'role', $spec );
	}
	$parts[] = str_replace( '{min}', (string) ehc_reading_minutes( $post_id ), ehc_text( $long ? 'reading_time' : 'reading_short' ) );
	return esc_html( implode( ' · ', array_filter( $parts ) ) );
}

function ehc_primary_category( $post_id = 0 ) {
	$cats = get_the_category( $post_id );
	return ( $cats && 'uncategorized' !== $cats[0]->slug ) ? $cats[0]->name : '';
}

/**
 * Logo: given attachment / custom logo, else the bundled logo from the style guide
 * ($variant 'dark' #3A2A21 for light backgrounds, 'gold' #A88446 for dark backgrounds).
 */
function ehc_logo( $attachment_id = 0, $class = 'ehc-logo', $variant = 'dark' ) {
	echo '<a class="' . esc_attr( $class ) . '" href="' . esc_url( home_url( '/' ) ) . '" rel="home">';
	$id = $attachment_id ? $attachment_id : (int) get_theme_mod( 'custom_logo' );
	if ( $id ) {
		echo wp_get_attachment_image( $id, 'medium', false, array( 'alt' => get_bloginfo( 'name' ), 'loading' => 'eager' ) );
	} else {
		$file = array( 'gold' === $variant ? 'logo-gold.svg' : 'logo-dark.svg', 380, 197 );
		printf( '<img src="%s" width="%d" height="%d" alt="%s">', esc_url( EHC_URI . '/assets/img/' . $file[0] ), $file[1], $file[2], esc_attr( get_bloginfo( 'name' ) ) );
	}
	echo '</a>';
}

/** Page URL by template file, cached per request. */
function ehc_template_url( $template ) {
	static $cache = array();
	if ( ! isset( $cache[ $template ] ) ) {
		$pages              = get_posts( array( 'post_type' => 'page', 'meta_key' => '_wp_page_template', 'meta_value' => $template, 'numberposts' => 1, 'fields' => 'ids', 'no_found_rows' => true ) );
		$cache[ $template ] = $pages ? get_permalink( $pages[0] ) : '';
	}
	return $cache[ $template ];
}

function ehc_posts_page_url() {
	$id = (int) get_option( 'page_for_posts' );
	return $id ? get_permalink( $id ) : '';
}

/** Language switcher when Polylang is active. */
function ehc_language_switcher() {
	if ( ! function_exists( 'pll_the_languages' ) ) {
		return;
	}
	$langs = pll_the_languages( array( 'raw' => 1, 'hide_if_empty' => 0 ) );
	if ( ! $langs ) {
		return;
	}
	echo '<nav class="ehc-lang" aria-label="' . esc_attr__( 'Keel', 'ehe-kliinik-custom' ) . '">';
	$links = array();
	foreach ( $langs as $lang ) {
		$links[] = '<a href="' . esc_url( $lang['url'] ) . '" lang="' . esc_attr( $lang['locale'] ) . '"' . ( $lang['current_lang'] ? ' aria-current="true"' : '' ) . '>' . esc_html( strtoupper( $lang['slug'] ) ) . '</a>';
	}
	echo implode( ' <span aria-hidden="true">/</span> ', $links ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- built from escaped parts.
	echo '</nav>';
}

/** Queries. */
function ehc_specialists( $limit = -1 ) {
	return get_posts( array( 'post_type' => 'ehe_specialist', 'numberposts' => $limit, 'orderby' => array( 'menu_order' => 'ASC', 'title' => 'ASC' ), 'no_found_rows' => true ) );
}

function ehc_services() {
	return get_posts( array( 'post_type' => 'ehe_service', 'numberposts' => -1, 'orderby' => array( 'menu_order' => 'ASC', 'title' => 'ASC' ), 'no_found_rows' => true ) );
}

/**
 * Menu highlight: WordPress marks the blog page as the parent of every custom post type single.
 * Highlight Spetsialistid / Teenused on their own singles instead.
 */
add_filter( 'nav_menu_css_class', function ( $classes, $item ) {
	$map = array(
		'ehe_specialist' => 'templates/page-specialists.php',
		'ehe_service'    => 'templates/page-services.php',
	);
	$type = is_singular( array_keys( $map ) ) ? get_post_type() : '';
	if ( ! $type || 'page' !== $item->object ) {
		return $classes;
	}
	$classes = array_diff( $classes, array( 'current_page_parent' ) );
	if ( get_page_template_slug( (int) $item->object_id ) === $map[ $type ] ) {
		$classes[] = 'current-menu-ancestor';
		$classes[] = 'current_page_parent';
	}
	return $classes;
}, 10, 2 );
