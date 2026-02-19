<?php

/**
 * @var array{
 *     posts: WP_Post[]
 * } $args
 */

$posts = $args['posts'] ?? [];

?>

<?php if ( count( $posts ) === 0 ): ?>
    <div class="h2 text-center">Записей нет...</div>
<?php else: ?>
    <ul class="blog-list">
		<?php foreach ( $posts as $post ): ?>
            <li class="blog-list__item">
				<?php get_template_part( 'template-parts/blog-item', null, array(
					'post' => $post,
				) ); ?>
            </li>
		<?php endforeach;
		wp_reset_postdata(); ?>
    </ul>
<?php endif; ?>