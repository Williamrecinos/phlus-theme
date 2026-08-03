<?php
/**
 * Phlus theme bootstrap.
 *
 * @package Phlus
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'PHLUS_VERSION', '2.0.0' );

/** Register theme features and navigation. */
function phlus_setup() {
	load_theme_textdomain( 'phlus', get_template_directory() . '/languages' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'custom-logo', array( 'height' => 48, 'width' => 160, 'flex-height' => true, 'flex-width' => true ) );
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script' ) );
	register_nav_menus( array( 'primary' => __( 'Primary navigation', 'phlus' ) ) );
}
add_action( 'after_setup_theme', 'phlus_setup' );

/** Load the small, dependency-free frontend. */
function phlus_enqueue_assets() {
	$theme_uri  = get_template_directory_uri();
	$theme_path = get_template_directory();

	wp_enqueue_style(
		'phlus-style',
		get_stylesheet_uri(),
		array(),
		(string) filemtime( $theme_path . '/style.css' )
	);

	wp_enqueue_script(
		'phlus-site',
		$theme_uri . '/assets/js/site.js',
		array(),
		(string) filemtime( $theme_path . '/assets/js/site.js' ),
		array( 'in_footer' => true, 'strategy' => 'defer' )
	);
}
add_action( 'wp_enqueue_scripts', 'phlus_enqueue_assets' );

/** Improve the hero's Largest Contentful Paint without preloading video. */
function phlus_resource_hints() {
	echo '<script>document.documentElement.classList.add("js")</script>' . "\n";
	if ( is_front_page() ) {
		echo '<link rel="preload" as="image" href="' . esc_url( get_template_directory_uri() . '/assets/images/hero_4.png' ) . '" fetchpriority="high">' . "\n";
	}
}
add_action( 'wp_head', 'phlus_resource_hints', 2 );

/** Add useful body classes for presentation hooks. */
function phlus_body_classes( $classes ) {
	$classes[] = 'phlus-theme';
	return $classes;
}
add_filter( 'body_class', 'phlus_body_classes' );
