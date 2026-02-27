<?php

const HEADER_MENU_LOCATION = 'header';
const FOOTER_MENU_LOCATION = 'footer';

add_action( 'after_setup_theme', 'theme_register_nav_menu' );

function theme_register_nav_menu(): void {
	register_nav_menu( HEADER_MENU_LOCATION, 'Шапка сайта' );
	register_nav_menu( FOOTER_MENU_LOCATION, 'Подвал сайта' );
}

add_action( 'after_setup_theme', function () {
	add_theme_support( 'title-tag' );
	add_theme_support( 'woocommerce' );
} );

add_filter( 'woocommerce_enqueue_styles', '__return_empty_array' );

add_action( 'widgets_init', function () {
	register_sidebar( [
		'name'          => 'Сайдбар каталога',
		'id'            => 'catalog-sidebar',
		'description'   => 'Область для фильтров и виджетов WooCommerce',
		'before_widget' => '<div id="%1$s" class="widget %2$s mb-4">',
		'after_widget'  => '</div>',
		'before_title'  => '<div class="widget-title h3 mb-3 d-lg-block d-none">',
		'after_title'   => '</div>',
	] );
} );

add_action( 'init', function () {
	register_taxonomy( 'attribute_group', [ 'product' ], [
		'label'              => 'Группы атрибутов',
		'public'             => false,
		'show_ui'            => true,
		'hierarchical'       => false,
		'show_admin_column'  => false,
		'show_in_quick_edit' => false,
		'rewrite'            => false,
	] );
} );

add_filter( 'wpc_mobile_width', function () {
	return 992;
} );

add_filter('wp_get_attachment_image_attributes', function ($attr, $attachment, $size) {

    // Проверяем mime type
    $mime = get_post_mime_type($attachment);
    if ($mime !== 'image/svg+xml') {
        return $attr;
    }

    // Если размер передан массивом [width, height]
    if (is_array($size) && count($size) === 2) {
        $width  = intval($size[0]);
        $height = intval($size[1]);

        if ($width > 0 && $height > 0) {
            $attr['width']  = $width;
            $attr['height'] = $height;
        }
    }

    return $attr;

}, 10, 3);
