<?php

if ( ! function_exists( 'wc_get_gallery_image_html' ) ) {
	return;
}

global $product;

$attachment_ids = $product->get_gallery_image_ids();
$main_image_id  = $product->get_image_id();

if ( $main_image_id && ! in_array( $main_image_id, $attachment_ids, true ) ) {
	array_unshift( $attachment_ids, $main_image_id );
}

$columns           = apply_filters( 'woocommerce_product_thumbnails_columns', 4 );
$post_thumbnail_id = $product->get_image_id();
$wrapper_classes   = apply_filters(
	'woocommerce_single_product_image_gallery_classes',
	array(
		'product-gallery',
		'swiper',
		'woocommerce-product-gallery',
		'woocommerce-product-gallery--' . ( $post_thumbnail_id ? 'with-images' : 'without-images' ),
	)
);

$placeholder_url = wc_placeholder_img_src();
$main_image_sizes = '(max-width: 575.98px) calc(100vw - 1.5rem), (max-width: 767.98px) 540px, (max-width: 991.98px) 352px, (max-width: 1199.98px) 472px, (max-width: 1399.98px) 562px, 652px';

$sliderOptions = array(
	'slidesPerView' => 'auto',
	'pagination' => array(
		'el' => '#productGalleryPagination',
	),
	'thumbs'        => array(
		'swiper' => array(
			'el'            => '#productThumbs',
			'slidesPerView' => 3,
			'spaceBetween'  => 8,
			'breakpoints'   => array(
				576 => array(
					'slidesPerView' => 4,
					'spaceBetween'  => 16,
				),
				768 => array(
					'slidesPerView' => 5,
				),
			)
		),
	),
);

?>

<div class="product__images">
    <div class="<?php echo esc_attr( implode( ' ', array_map( 'sanitize_html_class', $wrapper_classes ) ) ); ?>"
         data-js-slider-options="<?php echo esc_attr( json_encode( $sliderOptions ) ); ?>">
        <div class="product-gallery__wrapper woocommerce-product-gallery__wrapper swiper-wrapper">
			<?php if ( ! empty( $attachment_ids ) ) : ?>
				<?php foreach ( $attachment_ids as $index => $attachment_id ) : ?>
                    <div class="swiper-slide">
						<?php $full_image = wp_get_attachment_image_url( $attachment_id, 'large' ); ?>
						<?php $is_first_image = 0 === $index; ?>
                        <a href="<?php echo esc_url( $full_image ?: $placeholder_url ); ?>"
                           data-fslightbox>
							<?php echo wp_get_attachment_image( $attachment_id,
								'woocommerce_single',
								false,
								[
									'class'         => 'img-fluid',
									'sizes'         => $main_image_sizes,
									'fetchpriority' => $is_first_image ? 'high' : 'auto',
									'loading'       => $is_first_image ? 'eager' : 'lazy',
									'decoding'      => 'async',
								] ); ?>
                        </a>

                    </div>
				<?php endforeach; ?>
			<?php else : ?>
                <div class="swiper-slide">
                    <img src="<?php echo esc_url( $placeholder_url ); ?>"
                         alt="<?php esc_attr_e( 'Нет изображения', 'woocommerce' ); ?>" class="img-fluid"
                         loading="eager" decoding="async" fetchpriority="high"
                         sizes="<?php echo esc_attr( $main_image_sizes ); ?>"/>
                </div>
			<?php endif; ?>
        </div>
        <div class="swiper-pagination1" id="productGalleryPagination"></div>
        <div class="swiper-button-prev">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                 class="bi bi-arrow-left-circle-fill" viewBox="0 0 16 16">
                <path d="M8 0a8 8 0 1 0 0 16A8 8 0 0 0 8 0m3.5 7.5a.5.5 0 0 1 0 1H5.707l2.147 2.146a.5.5 0 0 1-.708.708l-3-3a.5.5 0 0 1 0-.708l3-3a.5.5 0 1 1 .708.708L5.707 7.5z"/>
            </svg>
        </div>
        <div class="swiper-button-next">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                 class="bi bi-arrow-right-circle-fill" viewBox="0 0 16 16">
                <path d="M8 0a8 8 0 1 1 0 16A8 8 0 0 1 8 0M4.5 7.5a.5.5 0 0 0 0 1h5.793l-2.147 2.146a.5.5 0 0 0 .708.708l3-3a.5.5 0 0 0 0-.708l-3-3a.5.5 0 1 0-.708.708L10.293 7.5z"/>
            </svg>
        </div>
    </div>
	<?php do_action( 'woocommerce_product_thumbnails' ); ?>
</div>
