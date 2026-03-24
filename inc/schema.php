<?php

function tb457_get_theme_contacts(): array {
	$phones    = tb457_get_theme_option( 'phones' ) ?: [];
	$phoneList = array_values( array_filter( array_column( $phones, 'phone' ) ) );
	$phoneMain = $phoneList[0] ?? '+375293842436';

	return [
		'address'   => tb457_get_theme_option( 'address' ),
		'email'     => tb457_get_theme_option( 'org_email' ) ?: "info@sam-reshu.by",
		'phones'    => $phoneList,
		'phoneMain' => $phoneMain,
	];
}

function tb457_get_publisher_schema( array $contacts ): array {
	$logo_id  = tb457_get_theme_option( 'logo' );
	$logo_url = $logo_id ? wp_get_attachment_image_url( $logo_id, 'full' ) : '';
	$org_name = tb457_get_theme_option( 'org_name' ) ?: get_bloginfo( 'name' );

	return [
		'@type'     => 'Organization',
		'name'      => $org_name,
		'url'       => home_url(),
		'logo'      => [
			'@type'  => 'ImageObject',
			'url'    => $logo_url,
			'width'  => 100,
			'height' => 100,
		],
		'image'     => $logo_url,
		'telephone' => $contacts['phoneMain'],
		'email'     => $contacts['email'],
		'address'   => [
			'@type'           => 'PostalAddress',
			'streetAddress'   => $contacts['address'],
			'addressLocality' => tb457_get_theme_option( 'org_city' ) ?: 'Минск',
			'addressCountry'  => tb457_get_theme_option( 'org_country' ) ?: 'BY',
		],
	];
}

function tb457_render_schema( array $schema ): void {
	if ( ! empty( $schema ) ) {
		echo '<script type="application/ld+json">' .
		     wp_json_encode( $schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT ) .
		     '</script>';
	}
}

function tb457_get_product_schema( WC_Product $product, array $contacts ): array {
	$post_id   = $product->get_id();
	$permalink = get_permalink( $post_id );

	$schema = [
		'@context'         => 'https://schema.org',
		'@type'            => 'Product',
		'name'             => get_the_title( $post_id ),
		'description'      => wp_strip_all_tags( $product->get_short_description() ?: get_the_excerpt( $post_id ) ),
		'sku'              => $product->get_sku() ?: 'samreshu-' . $post_id,
		'brand'            => [ '@type' => 'Brand', 'name' => tb457_get_theme_option( 'brand_name' ), ],
		'mainEntityOfPage' => [
			'@type' => 'WebPage',
			'@id'   => $permalink,
		],
		'offers'           => [
			'@type'           => 'Offer',
			'url'             => $permalink,
			'priceCurrency'   => get_woocommerce_currency(),
			'price'           => (string) floatval( $product->get_price() ),
			'availability'    => $product->is_in_stock()
				? 'https://schema.org/InStock'
				: 'https://schema.org/OutOfStock',
			'priceValidUntil' => date( 'Y-m-d', strtotime( '+1 year' ) ),
			'seller'          => tb457_get_publisher_schema( $contacts ),
		],
	];

	$images = array_filter( array_merge(
		[ wp_get_attachment_image_url( $product->get_image_id(), 'full' ) ],
		array_map( fn( $id ) => wp_get_attachment_image_url( $id, 'full' ), $product->get_gallery_image_ids() )
	) );
	if ( $images ) {
		$schema['image'] = $images;
	}

	$terms = wp_get_post_terms( $post_id, 'product_cat', [ 'fields' => 'names' ] );
	if ( $terms ) {
		$schema['category'] = $terms;
	}

	$attributes = [];
	foreach ( $product->get_attributes() as $attribute ) {
		$label  = wc_attribute_label( $attribute->get_name() );
		$values = implode( ', ', wc_get_product_terms( $post_id, $attribute->get_name(), [ 'fields' => 'names' ] ) );
		if ( $values ) {
			$attributes[] = [
				'@type' => 'PropertyValue',
				'name'  => $label,
				'value' => $values,
			];
		}
	}
	if ( $attributes ) {
		$schema['additionalProperty'] = $attributes;
	}

	return $schema;
}

function tb457_get_category_schema( WP_Term $term, array $contacts, array $products ): array {
	$term_link = get_term_link( $term );

	$item_list = array_values( array_filter( array_map( function ( $product_id, int $index ) {
		$product = wc_get_product( $product_id );
		if ( ! $product instanceof WC_Product ) {
			return null;
		}

		return [
			'@type'    => 'ListItem',
			'position' => $index + 1,
			'name'     => $product->get_name(),
			'url'      => get_permalink( $product->get_id() ),
		];
	}, $products, array_keys( $products ) ) ) );

	return [
		'@context'    => 'https://schema.org',
		'@type'       => 'CollectionPage',
		'name'        => $term->name,
		'description' => wp_strip_all_tags( term_description( $term->term_id ) ),
		'url'         => $term_link,
		'mainEntity'  => [
			'@type'           => 'ItemList',
			'itemListElement' => $item_list,
		],
		'publisher'   => tb457_get_publisher_schema( $contacts ),
	];
}
