<?php

global $product;

if ( ! is_a( $product, WC_Product::class ) || ! $product->is_visible() ) {
	return;
}
?>

<li <?php wc_product_class( 'product-item', $product ); ?>>
	<?php do_action( 'woocommerce_before_shop_loop_item' ); ?>

    <a href="<?php echo $product->get_permalink() ?>" class="product-item__image">
		<?php do_action( 'woocommerce_before_shop_loop_item_title' ); ?>
    </a>

	<?php
	do_action( 'woocommerce_shop_loop_item_title' );
	do_action( 'woocommerce_after_shop_loop_item_title' );
	do_action( 'woocommerce_after_shop_loop_item' );
	?>

    <div class="flex-grow-1 w-100 d-flex align-items-end">
        <button type="button" class="product-item__order-button button w-100"
                data-bs-toggle="modal"
                data-bs-target="#rentalModal"
                data-product-name="<?php echo esc_attr( $product->get_name() ); ?>"
                data-product-price="<?php echo esc_attr( $product->get_price_html() ); ?>"
                data-product-image="<?php echo esc_url( get_the_post_thumbnail_url( $product->get_id(),
			        [ 300, 300 ] ) ) ?: wc_placeholder_img_src(); ?>"
                data-product-link="<?php echo esc_url( get_permalink( $product->get_id() ) ); ?>">
            Арендовать
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                 class="bi bi-bag" viewBox="0 0 16 16">
                <path d="M8 1a2.5 2.5 0 0 1 2.5 2.5V4h-5v-.5A2.5 2.5 0 0 1 8 1m3.5 3v-.5a3.5 3.5 0 1 0-7 0V4H1v10a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V4zM2 5h12v9a1 1 0 0 1-1 1H3a1 1 0 0 1-1-1z"/>
            </svg>
        </button>
    </div>
</li>
