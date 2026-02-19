<?php

add_action( 'wp_ajax_tb457_get_products', 'tb457_fetch_products' );
add_action( 'wp_ajax_nopriv_tb457_get_products', 'tb457_fetch_products' );

function tb457_fetch_products(): void {
	$page     = tb457_get_page_number();
	$per_page = isset( $_GET['per_page'] ) ? (int) $_GET['per_page'] : PRODUCT_PER_PAGE;

	$result      = tb457_get_products( $page, $per_page, $_GET['orderby'] ?? null );
	$products    = $result['products'];
	$total_pages = $result['total_pages'];
	$total       = $result['total'];

	ob_start();
	get_template_part( 'template-parts/product-list', null, [ 'products' => $products ] );
	$product_list_html = ob_get_clean();

	ob_start();
	tb457_render_pagination( $page, $total_pages, $_GET['base'] ?? tb457_get_catalog_link() );
	$pagination_html = ob_get_clean();

	ob_start();
	tb457_render_products_count( $page, $per_page, $total );
	$count_html = ob_get_clean();

	wp_send_json_success( [
		'html' => [
			'products'   => $product_list_html,
			'pagination' => $pagination_html,
			'count'      => $count_html,
		],
	] );
}