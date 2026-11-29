<?php
defined( 'ABSPATH' ) || exit;

add_action( 'after_setup_theme', function () {
	$GLOBALS['content_width'] = 760;

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' ) );
	add_theme_support( 'custom-logo', array( 'height' => 80, 'width' => 240, 'flex-height' => true, 'flex-width' => true ) );

	add_image_size( 'ehc-portrait', 640, 760, true );
	add_image_size( 'ehc-card', 720, 480, true );

	register_nav_menus( array(
		'primary' => __( 'Peamenüü', 'ehe-kliinik-custom' ),
		'footer'  => __( 'Jaluse menüü', 'ehe-kliinik-custom' ),
	) );
} );

add_action( 'wp_enqueue_scripts', function () {
	wp_enqueue_style( 'ehc-main', EHC_URI . '/assets/css/main.css', array(), EHC_VERSION );
	wp_enqueue_script( 'ehc-main', EHC_URI . '/assets/js/main.js', array(), EHC_VERSION, array( 'in_footer' => true, 'strategy' => 'defer' ) );

	// Hero dandelion animation: front page with the default hero photo only.
	if ( is_front_page() && function_exists( 'ehc_opt' ) && ! ehc_opt( 'home', 'hero_bg' ) ) {
		wp_enqueue_script( 'ehc-hero-gl', EHC_URI . '/assets/js/hero-gl.js', array(), EHC_VERSION, array( 'in_footer' => true, 'strategy' => 'defer' ) );
	}

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
} );

// Preload the two fonts every page uses (latin subset).
add_action( 'wp_head', function () {
	foreach ( array( 'newsreader-normal-latin', 'dm-sans-normal-latin' ) as $font ) {
		printf( '<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n", esc_url( EHC_URI . '/assets/fonts/' . $font . '.woff2' ) );
	}
}, 2 );

// Adds .ehc-js before first paint so JS-dependent UI can be styled without layout shift.
add_action( 'wp_head', function () {
	wp_print_inline_script_tag( 'document.documentElement.classList.add("ehc-js")' );
}, 1 );

// Page templates live in templates/; WordPress finds them via the Template Name header.
