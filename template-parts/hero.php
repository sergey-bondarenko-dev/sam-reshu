<?php

$data          = tb457_get_hero_slides();
$slides        = $data['slides'];
$sliderOptions = array(
	'loop'               => $data['options']['loop'],
	'lazyPreloadPrevNext' => 1,
);

if ( $data['options']['autoplay'] ) {
	$sliderOptions['autoplay'] = array(
		'delay' => $data['options']['autoplayDelay'] * 1000,
	);
}

?>

<section class="hero">
    <div class="hero__inner">
        <div class="hero__slider swiper"
             data-js-slider-options="<?php echo esc_attr( json_encode( $sliderOptions ) ); ?>">
            <div class="hero__slider-wrapper swiper-wrapper">
				<?php foreach ( $slides as $index => $slide ):
					$title_block = sprintf( '<%s class="hero-slide__title h1">%s</%s>',
						$slide['title_tag'],
						esc_html( $slide['title'] ),
						$slide['title_tag'] );
					$is_first_slide = 0 === $index;
					$fetchpriority  = $is_first_slide ? 'high' : 'auto';
					$loading        = $is_first_slide ? 'eager' : 'lazy';
					$background_url = $slide['background'] ?? '';
					$background_id  = $background_url ? attachment_url_to_postid( $background_url ) : 0;
					$image_attrs    = array(
						'fetchpriority' => $fetchpriority,
						'loading'       => $loading,
						'decoding'      => 'async',
						'sizes'         => '100vw',
						'alt'           => '',
					);
					?>
                    <div class="hero__slider-slide swiper-slide">
                        <div class="hero-slide container">
							<?php echo $title_block; ?>
                            <div class="hero-slide__description">
								<?php echo nl2br( $slide['description'] ); ?>
                            </div>
                            <a href="<?php echo esc_url( $slide['button_link'] ); ?>"
                               class="hero-slide__link button">
								<?php echo esc_html( $slide['button_text'] ); ?>
                            </a>
                            <div class="hero-slide__bg">
								<?php if ( $background_id ) : ?>
									<?php echo wp_get_attachment_image( $background_id, array( 1905, 435 ), false, $image_attrs ); ?>
								<?php elseif ( $background_url ) : ?>
                                    <img src="<?php echo esc_url( $background_url ); ?>" width="1905" height="435"
                                         alt="" fetchpriority="<?php echo esc_attr( $fetchpriority ); ?>"
                                         loading="<?php echo esc_attr( $loading ); ?>" decoding="async"
                                         sizes="100vw">
								<?php endif; ?>
                            </div>
                        </div>
                    </div>
				<?php endforeach; ?>
            </div>
            <div class="hero__slider-pagination swiper-pagination"></div>

            <div class="hero__slider-prev-button swiper-button-prev">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                     class="bi bi-arrow-left-circle-fill" viewBox="0 0 16 16">
                    <path d="M8 0a8 8 0 1 0 0 16A8 8 0 0 0 8 0m3.5 7.5a.5.5 0 0 1 0 1H5.707l2.147 2.146a.5.5 0 0 1-.708.708l-3-3a.5.5 0 0 1 0-.708l3-3a.5.5 0 1 1 .708.708L5.707 7.5z"/>
                </svg>
            </div>
            <div class="hero__slider-next-button swiper-button-next">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                     class="bi bi-arrow-right-circle-fill" viewBox="0 0 16 16">
                    <path d="M8 0a8 8 0 1 1 0 16A8 8 0 0 1 8 0M4.5 7.5a.5.5 0 0 0 0 1h5.793l-2.147 2.146a.5.5 0 0 0 .708.708l3-3a.5.5 0 0 0 0-.708l-3-3a.5.5 0 1 0-.708.708L10.293 7.5z"/>
                </svg>
            </div>
        </div>
    </div>
</section>
