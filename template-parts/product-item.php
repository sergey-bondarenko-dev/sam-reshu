<?php

/**
 * @var array{
 *     product: WC_Product,
 *     image_sizes?: string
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
$product_thumb_id = get_post_thumbnail_id( $product_id );
$price_html      = $product->get_price_html();
$image_sizes     = $args['image_sizes'] ?? '';

?>

<div class="product-item">
    <a href="<?php echo esc_url( $product_link ); ?>" class="product-item__image"
       aria-label="<?php echo esc_attr( $product_name ); ?>" title="<?php echo esc_attr( $product_name ); ?>">
		<?php if ( $product_thumb_id ) : ?>
			<?php echo get_the_post_thumbnail( $product_id, 'woocommerce_thumbnail', array(
				'alt'      => '',
				'sizes'    => $image_sizes,
				'loading'  => 'lazy',
				'decoding' => 'async',
			) ); ?>
		<?php else : ?>
            <img src="<?php echo esc_url( $placeholder_img ); ?>" width="250" height="250" alt=""
				<?php if ( $image_sizes ) : ?>
                    sizes="<?php echo esc_attr( $image_sizes ); ?>"
				<?php endif; ?>
                 loading="lazy" decoding="async">
		<?php endif; ?>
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
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                 class="bi bi-bag" viewBox="0 0 16 16">
                <path d="M8 1a2.5 2.5 0 0 1 2.5 2.5V4h-5v-.5A2.5 2.5 0 0 1 8 1m3.5 3v-.5a3.5 3.5 0 1 0-7 0V4H1v10a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V4zM2 5h12v9a1 1 0 0 1-1 1H3a1 1 0 0 1-1-1z"/>
            </svg>
        </button>
    </div>
</div>
