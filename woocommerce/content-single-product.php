<?php

global $product;

do_action( 'woocommerce_before_single_product' );

if ( post_password_required() ) {
	echo get_the_password_form(); // WPCS: XSS ok.

	return;
}
?>

<div id="product-<?php the_ID(); ?>" <?php wc_product_class( 'product-page', $product ); ?>>
    <div class="product-page__body">
        <div class="product-page__right">
			<?php do_action( 'woocommerce_before_single_product_summary' ); ?>

			<?php if ( $description = $product->get_description() ): ?>
                <hr>
                <div class="product-page__description">
					<?php echo $description; ?>
                </div>
			<?php endif; ?>
        </div>

        <div class="product-page__summary summary entry-summary">
			<?php do_action( 'woocommerce_single_product_summary' ); ?>
            <div class="product-page__call">
                <div class="product-page__call-group">
                    <div class="product-page__call-title h3">
                        Позвонить:
                    </div>
                    <div class="product-page__call-body">
                        <div class="icon-text">
                            <div class="icon-text__icon">
                                <i class="bi bi-telephone-fill"></i>
                            </div>
                            <div class="icon-text__text">
								<?php echo tb457_phones(); ?>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="product-page__call-group">
                    <div class="product-page__call-title h3">
                        Написать:
                    </div>
                    <div class="product-page__call-body">
						<?php echo tb457_socials(); ?>
                    </div>
                </div>
            </div>
            <button type="button" class="product-item__order-button button button--lg" data-bs-toggle="modal"
                    data-bs-target="#rentalModal"
                    data-product-name="<?php echo esc_attr( $product->get_name() ); ?>"
                    data-product-price="<?php echo esc_attr( $product->get_price_html() ); ?>"
                    data-product-image="<?php echo esc_url( get_the_post_thumbnail_url( $product->get_id(),
				        [ 300, 300 ] ) ) ?: wc_placeholder_img_src(); ?>"
                    data-product-link="<?php echo esc_url( get_permalink( $product->get_id() ) ); ?>">
                Арендовать
                <i class="bi bi-bag"></i>
            </button>
			<?php if ( $extra_description = tb457_product_extra_description() ): ?>
                <hr>
                <div class="product-page__extra-description">
					<?php echo $extra_description; ?>
                </div>
			<?php endif; ?>
        </div>

		<?php do_action( 'woocommerce_after_single_product_summary' ); ?>
    </div>
    <div class="product-page__attrs">
		<?php wc_get_template_part( 'single-product/attributes-grouped' ); ?>
    </div>
    <div class="product-page__related">
		<?php woocommerce_related_products(); ?>
    </div>
</div>

<?php do_action( 'woocommerce_after_single_product' ); ?>
