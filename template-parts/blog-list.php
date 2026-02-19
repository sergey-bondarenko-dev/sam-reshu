<?php

/**
 * @var array{
 *     posts: WP_Post[]
 * } $args
 */

$posts = $args['posts'] ?? [];
$image_sizes = '(max-width: 575.98px) calc(100vw - 1.5rem), (max-width: 767.98px) 262px, (max-width: 991.98px) 229px, (max-width: 1199.98px) 309px, (max-width: 1399.98px) 280px, 318px';

?>

<?php if ( count( $posts ) === 0 ): ?>
    <div class="h2 text-center">Записей нет...</div>
<?php else: ?>
    <ul class="blog-list">
		<?php foreach ( $posts as $post ): ?>
            <li class="blog-list__item">
				<?php get_template_part( 'template-parts/blog-item', null, array(
					'post'        => $post,
					'image_sizes' => $image_sizes,
				) ); ?>
            </li>
		<?php endforeach;
		wp_reset_postdata(); ?>
    </ul>
<?php endif; ?>
