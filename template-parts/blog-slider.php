<?php

/**
 * @var array{
 *     posts: WP_Post[]
 * } $args
 */

$posts = $args['posts'] ?? [];
$image_sizes = '(max-width: 575.98px) calc(100vw - 1.5rem), (max-width: 767.98px) 262px, (max-width: 991.98px) 352px, (max-width: 1199.98px) 228px, (max-width: 1399.98px) 273px, 318px';

$sliderOptions = array(
	'slidesPerView' => 1,
	'spaceBetween'  => 8,
	'breakpoints'   => array(
		576 => array(
			'slidesPerView' => 2,
			'spaceBetween'  => 16,
		),
		992 => array(
			'slidesPerView' => 4,
		),
	),
);
?>

<?php if ( count( $posts ) === 0 ): ?>
    <div class="h2 text-center">Записей нет...</div>
<?php else: ?>
    <div class="blog-slider">
        <div class="blog-slider__slider swiper"
             data-js-slider-options="<?php echo esc_attr( json_encode( $sliderOptions ) ); ?>">
            <div class="swiper-wrapper justify-content-lg-center">
				<?php foreach ( $posts as $post ): ?>
                    <div class="swiper-slide blog-slider__slide">
						<?php get_template_part( 'template-parts/blog-item', null, [
							'post'        => $post,
							'image_sizes' => $image_sizes,
						] ); ?>
                    </div>
				<?php endforeach;
				wp_reset_postdata(); ?>
            </div>

            <div class="swiper-button-prev">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                     class="bi bi-arrow-left-circle-fill" viewBox="0 0 16 16">
                    <path
                            d="M8 0a8 8 0 1 0 0 16A8 8 0 0 0 8 0m3.5 7.5a.5.5 0 0 1 0 1H5.707l2.147 2.146a.5.5 0 0 1-.708.708l-3-3a.5.5 0 0 1 0-.708l3-3a.5.5 0 1 1 .708.708L5.707 7.5z"/>
                </svg>
            </div>
            <div class="swiper-button-next">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                     class="bi bi-arrow-right-circle-fill" viewBox="0 0 16 16">
                    <path
                            d="M8 0a8 8 0 1 1 0 16A8 8 0 0 1 8 0M4.5 7.5a.5.5 0 0 0 0 1h5.793l-2.147 2.146a.5.5 0 0 0 .708.708l3-3a.5.5 0 0 0 0-.708l-3-3a.5.5 0 1 0-.708.708L10.293 7.5z"/>
                </svg>
            </div>
        </div>
    </div>

<?php endif; ?>
