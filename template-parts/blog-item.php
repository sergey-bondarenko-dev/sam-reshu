<?php

/**
 * @var array{
 *     post: WP_Post,
 *     image_sizes?: string
 * } $args
 */

$post = $args['post'] ?? null;

if ( ! $post ) {
	return;
}

$post_id      = $post->ID;
$title        = get_the_title( $post_id );
$permalink    = get_permalink( $post_id );
$display_date = get_the_date( 'j F Y', $post_id );
$iso_date     = get_the_date( 'c', $post_id );
$excerpt      = get_the_excerpt( $post_id );
$thumbnail_id = get_post_thumbnail_id( $post_id );
$image_sizes  = $args['image_sizes'] ?? '';

?>

<div class="blog-item">
    <a href="<?php echo esc_url( $permalink ); ?>" class="blog-item__image"
       aria-label="<?php echo esc_attr( $title ); ?>" title="<?php echo esc_attr( $title ); ?>">
		<?php if ( $thumbnail_id ) : ?>
			<?php echo get_the_post_thumbnail( $post_id, [ 250, 250 ], array(
				'alt'      => '',
				'sizes'    => $image_sizes,
				'loading'  => 'lazy',
				'decoding' => 'async',
			) ); ?>
		<?php else : ?>
            <img src="<?php echo esc_url( NO_IMAGE_URL ); ?>" width="250" height="250" alt=""
				<?php if ( $image_sizes ) : ?>
                    sizes="<?php echo esc_attr( $image_sizes ); ?>"
				<?php endif; ?>
                 loading="lazy" decoding="async">
		<?php endif; ?>
    </a>
    <h3 class="blog-item__title">
        <a href="<?php echo esc_url( $permalink ); ?>"><?php echo esc_html( $title ); ?></a>
    </h3>
    <div class="blog-item__description">
		<?php echo esc_html( $excerpt ); ?>
    </div>
    <a href="<?php echo esc_url( $permalink ); ?>" class="blog-item__more-link">
        Подробнее
    </a>
</div>
