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

define( 'NO_IMAGE_URL', asset( '/assets/images/no-image.jpg' ) );