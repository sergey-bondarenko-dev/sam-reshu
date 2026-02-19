<?php

global $product;

?>

<?php if ( $price_html = $product->get_price_html() ) : ?>
    <div class="product-item__price">
        <span class="product-item__price-amount"><?php echo wp_kses_post( $price_html ); ?></span>
    </div>
<?php endif; ?>
