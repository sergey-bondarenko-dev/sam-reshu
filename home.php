<?php

get_header();

$query = new WP_Query( [
	'post_type'      => 'post',
	'post_status'    => 'publish',
	'posts_per_page' => get_option( 'posts_per_page' ),
	'paged'          => get_query_var( 'paged' ) ?: 1,
] );

$page_for_posts = get_option( 'page_for_posts' );
$page_title = $page_for_posts ? get_the_title( $page_for_posts ) : 'Блог';

?>

<main class="content page">
    <div class="page__header">
        <h1 class="page__title container">
			<?php echo $page_title; ?>
        </h1>
    </div>
    <div class="page__inner container">
        <div class="page__body">
			<?php
			get_template_part( 'template-parts/blog-list', null, [
				'posts' => $query->posts,
			] );
			?>

			<?php
			$links = paginate_links( [
				'type'      => 'array',
				'mid_size'  => 2,
				'prev_text' => '←',
				'next_text' => '→',
			] );

			if ( $links ) :
				?>
                <nav aria-label="Навигация по страницам">
                    <ul class="pagination justify-content-center mt-4">
						<?php foreach ( $links as $link ) : ?>
                            <li class="page-item<?php echo str_contains( $link, 'current' ) ? ' active' : ''; ?>">
								<?php echo str_replace( 'page-numbers', 'page-link', $link ); ?>
                            </li>
						<?php endforeach; ?>
                    </ul>
                </nav>
			<?php endif; ?>

        </div>
    </div>
</main>

<?php get_footer(); ?>
