<?php

/**
 * @var array{
 *     product: WC_Product
 * } $args
 */

$product = $args['product'] ?? null;

if ( ! $product ) {
	return;
}

$product_id      = $product->get_id();
$product_name    = $product->get_name();
$product_link    = get_permalink( $product_id );
$placeholder_img = wc_placeholder_img_src();
$product_img     = get_the_post_thumbnail_url( $product_id, 'woocommerce_thumbnail' ) ?: $placeholder_img;
$price_html      = $product->get_price_html();

?>

<div class="product-item">
    <a href="<?php echo esc_url( $product_link ); ?>" class="product-item__image"
       aria-label="<?php echo esc_attr( $product_name ); ?>" title="<?php echo esc_attr( $product_name ); ?>">
        <img src="<?php echo esc_url( $product_img ); ?>" width="250" height="250" alt="">
    </a>
    <h3 class="product-item__title">
        <a href="<?php echo esc_url( $product_link ); ?>">
			<?php echo esc_html( $product_name ); ?>
        </a>
    </h3>
	<?php if ( $price_html ) : ?>
        <div class="product-item__price">
            <span class="product-item__price-amount"><?php echo wp_kses_post( $price_html ); ?></span>
        </div>
	<?php endif; ?>
    <div class="flex-grow-1 w-100 d-flex align-items-end">
        <button type="button" class="product-item__order-button button w-100" data-bs-toggle="modal"
                data-bs-target="#rentalModal"
                data-product-name="<?php echo esc_attr( $product->get_name() ); ?>"
                data-product-price="<?php echo esc_attr( $product->get_price_html() ); ?>"
                data-product-image="<?php echo esc_url( get_the_post_thumbnail_url( $product->get_id(),
			        [ 300, 300 ] ) ) ?: $placeholder_img; ?>"
                data-product-link="<?php echo esc_url( get_permalink( $product->get_id() ) ); ?>">
            Арендовать
            <i class="bi bi-bag"></i>
        </button>
    </div>
</div>