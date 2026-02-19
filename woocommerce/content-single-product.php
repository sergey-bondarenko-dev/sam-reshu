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
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                                     class="bi bi-telephone-fill" viewBox="0 0 16 16">
                                    <path fill-rule="evenodd" d="M1.885.511a1.745 1.745 0 0 1 2.61.163L6.29 2.98c.329.423.445.974.315 1.494l-.547 2.19a.68.68 0 0 0 .178.643l2.457 2.457a.68.68 0 0 0 .644.178l2.189-.547a1.75 1.75 0 0 1 1.494.315l2.306 1.794c.829.645.905 1.87.163 2.611l-1.034 1.034c-.74.74-1.846 1.065-2.877.702a18.6 18.6 0 0 1-7.01-4.42 18.6 18.6 0 0 1-4.42-7.009c-.362-1.03-.037-2.137.703-2.877z"/>
                                </svg>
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
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                     class="bi bi-bag" viewBox="0 0 16 16">
                    <path d="M8 1a2.5 2.5 0 0 1 2.5 2.5V4h-5v-.5A2.5 2.5 0 0 1 8 1m3.5 3v-.5a3.5 3.5 0 1 0-7 0V4H1v10a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V4zM2 5h12v9a1 1 0 0 1-1 1H3a1 1 0 0 1-1-1z"/>
                </svg>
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
