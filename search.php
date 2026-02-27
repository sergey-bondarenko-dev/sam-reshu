<?php

get_header();

$search_query = get_search_query();
$result_count = (int) $wp_query->found_posts;
$paged        = max( 1, get_query_var( 'paged' ) );

?>

<main class="content page">
    <div class="page__header">
        <h1 class="page__title container">
            Поиск по сайту
        </h1>
    </div>
    <div class="page__inner container">
        <div class="page__body">
            <div class="mb-4">
				<?= do_shortcode( '[ivory-search id="150" title="Custom Search Form"]' ); ?>
            </div>

			<?php if ( $search_query !== '' ) : ?>
                <p class="mb-4">
                    Результаты по запросу:
                    <b><?php echo esc_html( $search_query ); ?></b>
                    (<?php echo esc_html( (string) $result_count ); ?>)
                </p>
			<?php endif; ?>

			<?php if ( have_posts() ) : ?>
                <ul class="list-unstyled d-grid gap-3">
					<?php while ( have_posts() ) : the_post(); ?>
						<?php
						$post_type_object = get_post_type_object( get_post_type() );
						$post_type_label  = ( $post_type_object && isset( $post_type_object->labels->singular_name ) )
							? $post_type_object->labels->singular_name
							: 'Запись';
						?>
                        <li class="border rounded p-3 bg-white">
                            <h2 class="h5 mb-2">
                                <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                            </h2>
                            <div class="small text-muted mb-2">
                                <?php echo esc_html( $post_type_label ); ?>
                                ·
                                <time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>">
									<?php echo esc_html( get_the_date( 'd.m.Y' ) ); ?>
                                </time>
                            </div>
                            <div>
								<?php the_excerpt(); ?>
                            </div>
                        </li>
					<?php endwhile; ?>
                </ul>

				<?php
				$links = paginate_links( [
					'current'   => $paged,
					'total'     => max( 1, (int) $wp_query->max_num_pages ),
					'type'      => 'array',
					'mid_size'  => 2,
					'prev_text' => '←',
					'next_text' => '→',
					'add_args'  => [
						's' => $search_query,
					],
				] );

				if ( $links ) :
					?>
                    <nav class="mt-4" aria-label="Навигация по результатам поиска">
                        <ul class="pagination justify-content-center mb-0">
							<?php foreach ( $links as $link ) : ?>
                                <li class="page-item<?php echo str_contains( $link, 'current' ) ? ' active' : ''; ?>">
									<?php echo str_replace( 'page-numbers', 'page-link', $link ); ?>
                                </li>
							<?php endforeach; ?>
                        </ul>
                    </nav>
				<?php endif; ?>

			<?php else : ?>
                <div class="alert alert-light border mb-0" role="status">
                    Ничего не найдено. Попробуйте изменить поисковый запрос.
                </div>
			<?php endif; ?>
        </div>
    </div>
</main>

<?php get_footer(); ?>
