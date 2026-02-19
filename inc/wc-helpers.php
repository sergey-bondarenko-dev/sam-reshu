<?php

const PRODUCT_PER_PAGE = 3;

function tb457_wc_category_nav(
	string|false $container_class = 'catalog-nav',
	string $list_class = 'catalog-list',
	string $item_class = 'catalog-item',
	bool $withMisc = false,
): string {
	/** @var WP_Term[] $categories */
	$categories = get_terms( [
		'taxonomy'   => 'product_cat',
		'hide_empty' => false,
		'parent'     => 0,
	] );

	if ( empty( $categories ) || is_wp_error( $categories ) ) {
		return '';
	}

	$html = '';
	if ( $container_class ) {
		$html = '<nav class="' . esc_attr( $container_class ) . '">';
	}
	$html .= '<ul class="' . esc_attr( $list_class ) . '">';

	foreach ( $categories as $cat ) {
		if ( ! $withMisc && $cat->slug === 'misc' ) {
			continue;
		}

		$url   = get_term_link( $cat );
		$title = esc_html( $cat->name );

		$html .= '<li class="' . esc_attr( $item_class ) . '">';
		$html .= '<a href="' . esc_url( $url ) . '">' . $title . '</a>';
		$html .= '</li>';
	}

	$html .= '</ul>';
	if ( $container_class ) {
		$html .= '</nav>';
	}

	return $html;
}

/**
 * @return WC_Product[]
 */
function tb457_get_latest_products( int $limit ): array {
	$args = [
		'post_type'      => 'product',
		'post_status'    => 'publish',
		'posts_per_page' => $limit,
		'orderby'        => 'date',
		'order'          => 'DESC',
	];

	$query    = new WP_Query( $args );
	$products = [];

	foreach ( $query->posts as $post ) {
		$product = wc_get_product( $post->ID );
		if ( $product ) {
			$products[] = $product;
		}
	}

	wp_reset_postdata();

	return $products;
}

function tb457_get_catalog_link(): string {
	return get_permalink( wc_get_page_id( 'shop' ) );
}

/**
 * Получает товары WooCommerce с пагинацией
 *
 * @param int $paged
 * @param int $per_page
 * @param string|null $orderby
 *
 * @return array{
 *     products: WC_Product[],
 *     max_pages: int,
 *     total: int,
 * }
 */
function tb457_get_products(
	int $paged = 1,
	int $per_page = PRODUCT_PER_PAGE,
	?string $orderby = '',
): array {
	$sort = tb457_parse_orderby( $orderby );

	$args = [
		'post_type'      => 'product',
		'post_status'    => 'publish',
		'posts_per_page' => $per_page,
		'paged'          => $paged,
		'orderby'        => $sort['orderby'],
		'order'          => $sort['order'],
	];


	if ( ! empty( $sort['meta_key'] ) ) {
		$args['meta_key'] = $sort['meta_key'];
	}

	$query = new WP_Query( $args );

	$products = [];

	foreach ( $query->posts as $post ) {
		$product = wc_get_product( $post->ID );
		if ( $product instanceof WC_Product ) {
			$products[] = $product;
		}
	}

	wp_reset_postdata();

	return [
		'products'    => $products,
		'total_pages' => $query->max_num_pages,
		'total'       => $query->found_posts,
	];
}

/**
 * Рендерит селект сортировки товаров
 *
 * @param string|null $current Текущий выбранный вариант
 */
function tb457_render_sorting_select( ?string $current = null ): void {
	$options = [
		'menu_order' => 'По умолчанию',
		'price'      => 'Сначала дешевле',
		'price-desc' => 'Сначала дороже',
	];

	$current = $_GET['orderby'] ?? $current ?? 'menu_order';

	echo '<select id="catalog-sorting" class="form-select w-auto" aria-label="Сортировка товаров">';
	foreach ( $options as $value => $label ) {
		$selected = selected( $current, $value, false );
		echo "<option value=\"$value\" $selected>$label</option>";
	}
	echo '</select>';
}

/**
 * @param int $page
 * @param int $per_page
 * @param int $total
 */
function tb457_render_products_count( int $page, int $per_page, int $total ): void {
	$shown = min( $total, $page * $per_page );

	echo sprintf( "<p class=\"products-count mb-0 \">Показано %s из %s товаров </p>",
		esc_html( $shown ),
		esc_html( $total )
	);
}

/**
 * Преобразует значение сортировки из select в параметры WP_Query
 *
 * @param string|null $orderby_param Значение из $_GET['orderby'] или select
 *
 * @return array{orderby: string, order: string, meta_key?: string|null}
 */
function tb457_parse_orderby( ?string $orderby_param ): array {
	$orderby_param = $orderby_param ?: 'menu_order';

	return match ( $orderby_param ) {
		'menu_order' => [
			'orderby' => 'menu_order',
			'order'   => 'ASC',
		],

		'price' => [
			'orderby'  => 'meta_value_num',
			'order'    => 'ASC',
			'meta_key' => '_price',
		],

		'price-desc' => [
			'orderby'  => 'meta_value_num',
			'order'    => 'DESC',
			'meta_key' => '_price',
		],

		default => [
			'orderby' => 'date',
			'order'   => 'DESC',
		],
	};
}




