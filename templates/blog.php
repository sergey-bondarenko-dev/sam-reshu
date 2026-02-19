<?php

/**
 * Template Name: Блог
 */

get_header();

$query = new WP_Query( [
	'post_type'      => 'post',
	'post_status'    => 'publish',
	'posts_per_page' => 9,
	'paged'          => get_query_var( 'paged' ) ?: 1,
] );

?>

<main class="content page">
    <div class="page__header">
        <h1 class="page__title container">
			<?php the_title(); ?>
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
			the_posts_pagination( [
				'mid_size'           => 2,
				'prev_text'          => __( '← Назад', 'samreshu' ),
				'next_text'          => __( 'Вперёд →', 'samreshu' ),
				'screen_reader_text' => '',
			] );
			?>
        </div>
    </div>
</main>

<?php get_footer(); ?>
