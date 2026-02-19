<?php

/**
 * @var array{
 *     post: WP_Post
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
$thumbnail    = get_the_post_thumbnail_url( $post_id, [ 250, 250 ] ) ?: NO_IMAGE_URL;

?>

<div class="blog-item">
    <a href="<?php echo esc_url( $permalink ); ?>" class="blog-item__image"
       aria-label="<?php echo esc_attr( $title ); ?>" title="<?php echo esc_attr( $title ); ?>">
        <img src="<?php echo esc_url( $thumbnail ); ?>" width="250" height="250" alt="">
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