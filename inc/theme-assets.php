<?php

function asset( string $path ): string {
	$path     = trim( $path, '/' );
	$realPath = get_template_directory() . '/' . $path;

	return get_template_directory_uri() . '/' . $path . '?v=' . filemtime( $realPath );
}

add_action( 'wp_enqueue_scripts', 'theme_add_assets' );

function theme_add_assets(): void {
	wp_enqueue_style( 'main', asset( '/build/main.css' ) );
	wp_enqueue_script( 'main', asset( '/build/main.js' ), array(), null, true );
}

add_action( 'wp_default_scripts', 'tb457_disable_jquery_migrate' );
function tb457_disable_jquery_migrate( WP_Scripts $scripts ): void {
	if ( is_admin() ) {
		return;
	}

	if ( isset( $scripts->registered['jquery'] ) && is_array( $scripts->registered['jquery']->deps ) ) {
		$scripts->registered['jquery']->deps = array_diff(
			$scripts->registered['jquery']->deps,
			array( 'jquery-migrate' )
		);
	}
}

add_action( 'init', 'tb457_disable_emoji_assets' );
function tb457_disable_emoji_assets(): void {
	remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
	remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
	remove_action( 'wp_print_styles', 'print_emoji_styles' );
	remove_action( 'admin_print_styles', 'print_emoji_styles' );
	remove_filter( 'the_content_feed', 'wp_staticize_emoji' );
	remove_filter( 'comment_text_rss', 'wp_staticize_emoji' );
	remove_filter( 'wp_mail', 'wp_staticize_emoji_for_email' );
	add_filter( 'tiny_mce_plugins', static function ( array $plugins ): array {
		return array_diff( $plugins, array( 'wpemoji' ) );
	} );
	add_filter( 'emoji_svg_url', '__return_false' );
}

add_action( 'wp_enqueue_scripts', 'tb457_dequeue_unused_assets', 100 );
function tb457_dequeue_unused_assets(): void {
	$handles = array(
		'wc-blocks-style',
		'brands-styles',
		'woocommerce-coming-soon',
	);

	foreach ( $handles as $handle ) {
		wp_dequeue_style( $handle );
		wp_deregister_style( $handle );
		wp_dequeue_script( $handle );
		wp_deregister_script( $handle );
	}
}

define( 'NO_IMAGE_URL', asset( '/assets/images/no-image.jpg' ) );
