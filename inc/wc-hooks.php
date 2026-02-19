<?php /** @noinspection HtmlUnknownAttribute */

remove_action( 'woocommerce_before_main_content', 'woocommerce_breadcrumb', 20 );
remove_action( 'woocommerce_before_shop_loop', 'woocommerce_output_all_notices' );
remove_action( 'woocommerce_before_shop_loop_item', 'woocommerce_template_loop_product_link_open' );
remove_action( 'woocommerce_before_shop_loop_item_title', 'woocommerce_show_product_loop_sale_flash' );
remove_action( 'woocommerce_shop_loop_item_title', 'woocommerce_template_loop_product_title' );
remove_action( 'woocommerce_after_shop_loop_item_title', 'woocommerce_template_loop_rating', 5 );
remove_action(
	'woocommerce_after_shop_loop_item',
	'woocommerce_template_loop_product_link_close',
	5
);
remove_action(
	'woocommerce_after_shop_loop_item',
	'woocommerce_template_loop_add_to_cart',
);

add_action( 'woocommerce_shop_loop_item_title', function () {
	$classes = esc_attr( apply_filters( 'woocommerce_product_loop_title_classes',
		'product-item__title h3' ) );
	$title   = get_the_title();
	$link    = get_permalink();

	echo "<h2 class='$classes'><a href='$link'>$title</a></h2> ";
} );

add_filter(
	'woocommerce_catalog_orderby',
	function ( array $sort_by ) {
		unset( $sort_by['popularity'] );
		unset( $sort_by['rating'] );

		return $sort_by;
	}
);

remove_action( 'woocommerce_before_single_product', 'woocommerce_output_all_notices' );
remove_action( 'woocommerce_before_single_product_summary', 'woocommerce_show_product_sale_flash' );

remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_rating' );
remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_add_to_cart', 30 );

add_filter( 'woocommerce_get_price_html', function ( $price_html, $product ) {
	$price_type = tb457_get_post_meta( $product->get_id(), 'tb457_price_type' );

	if ( ! $price_type ) {
		$price_type = 'per_day';
	}

	if ( $price_type === 'per_day' ) {
		$price_html = sprintf(
			'<div class="price-wrapper">
				<span class="price-label">Аренда:</span>
				<span class="price-value">%s</span>
				<span class="price-period">/ сутки</span>
			</div>',
			$price_html
		);
	} else {
		$price_html = sprintf(
			'<div class="price-wrapper">
				<span class="price-label">Цена:</span>
				<span class="price-value">%s</span>
			</div>',
			$price_html
		);
	}

	return $price_html;
}, 10, 2 );

add_filter( 'woocommerce_currency_symbol', function ( $currency_symbol, $currency ) {
	if ( $currency === 'BYN' ) {
		$currency_symbol = 'BYN';
	}

	return $currency_symbol;
}, 10, 2 );

remove_action( 'woocommerce_after_single_product_summary', 'woocommerce_output_product_data_tabs' );
remove_action( 'woocommerce_after_single_product_summary', 'woocommerce_upsell_display', 15 );
remove_action( 'woocommerce_after_single_product_summary', 'woocommerce_output_related_products', 20 );

add_action( 'woocommerce_after_add_attribute_fields', function () {
	tb457_render_attribute_group_field();
} );

add_action( 'woocommerce_after_edit_attribute_fields', function () {
	$attribute_id = isset( $_GET['edit'] ) ? (int) $_GET['edit'] : 0;
	tb457_render_attribute_group_field( $attribute_id );
} );

add_action( 'woocommerce_attribute_added', function ( $id ) {
	if ( isset( $_POST['attribute_group'] ) ) {
		update_option( "attribute_group_$id", (int) $_POST['attribute_group'] );
	}
} );

add_action( 'woocommerce_attribute_updated', function ( $id ) {
	if ( isset( $_POST['attribute_group'] ) ) {
		update_option( "attribute_group_$id", (int) $_POST['attribute_group'] );
	}
} );

function tb457_render_attribute_group_field( ?int $attribute_id = null ): void {
	$groups = get_terms( [
		'taxonomy' => 'attribute_group',
		'hide_empty' => false,
	] );

	$current_group = $attribute_id ? (int) get_option( "attribute_group_$attribute_id" ) : 0;

	echo '<tr class="form-field">
		<th scope="row"><label for="attribute_group">Группа атрибутов</label></th>
		<td><select name="attribute_group" id="attribute_group">
			<option value="">— Не выбрана —</option>';

	foreach ( $groups as $group ) {
		printf(
			'<option value="%d" %s>%s</option>',
			$group->term_id,
			selected( $current_group, $group->term_id, false ),
			esc_html( $group->name )
		);
	}

	echo '</select></td></tr>';
}

add_filter( 'wpseo_json_ld_output', function ( $data ) {
	if ( is_product() || is_product_category() ) {
		return [];
	}

	return $data;
} );
