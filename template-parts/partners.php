<?php

$partners = tb457_get_partners_gallery();
$image_sizes = '(max-width: 389.98px) calc(100vw - 1.5rem), (max-width: 575.98px) calc((100vw - 3.5rem) / 2), (max-width: 767.98px) 159px, (max-width: 991.98px) 156px, (max-width: 1199.98px) 166px, (max-width: 1399.98px) 163px, 193px';

$sliderOptions = array(
	'slidesPerView'  => 1,
	'slidesPerGroup' => 1,
	'spaceBetween'   => 32,
	"loop"           => true,
	'breakpoints'    => array(
		390  => array(
			'slidesPerView'  => 2,
			'slidesPerGroup' => 2,
		),
		576  => array(
			'slidesPerView'  => 3,
			'slidesPerGroup' => 3,
		),
		768  => array(
			'slidesPerView'  => 4,
			'slidesPerGroup' => 4,
		),
		992  => array(
			'slidesPerView'  => 5,
			'slidesPerGroup' => 5,
		),
		1200 => array(
			'slidesPerView'  => 6,
			'slidesPerGroup' => 6,
		),
	)
);

?>

<section class="section" aria-labelledby="partnersTitle">
    <div class="section__inner container">
        <h2 class="section__title" id="partnersTitle">Наши партнеры</h2>
        <div class="partners">
            <div class="partners__slider swiper pb-5"
                 data-js-slider-options="<?php echo esc_attr( json_encode( $sliderOptions ) ); ?>">
                <div class="swiper-wrapper">
					<?php foreach ( $partners as $partner ):
						$has_link = (bool) $partner['link'];
						$link = $has_link ? esc_url( $partner['link'] ) : '';
						$label = $has_link ? esc_attr( $partner['label'] ) : '';
						$image = wp_get_attachment_image( $partner['logo_id'], 'medium', false, array(
							'sizes'    => $image_sizes,
							'loading'  => 'lazy',
							'decoding' => 'async',
						) );
						?>
                        <div class="swiper-slide d-flex justify-content-center align-items-center h-auto">
							<?php if ( $has_link ): ?>
                                <a href="<?php echo $link; ?>" aria-label="<?php echo $label; ?>"
                                   title="<?php echo $label; ?>"
                                   class="d-inline-block">
									<?php echo $image; ?>
                                </a>
							<?php else: ?>
								<?php echo $image; ?>
							<?php endif; ?>

                        </div>
					<?php endforeach; ?>
                </div>
                <div class="swiper-pagination"></div>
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
        </div>
    </div>
</section>
