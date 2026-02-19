<?php

/**
 * Получить три последние обычные записи (посты блога)
 *
 * @return WP_Post[]
 */
function tb457_get_latest_posts( int $limit ): array {
	return get_posts( [
		'numberposts' => $limit,
		'post_type'   => 'post',
		'post_status' => 'publish',
		'orderby'     => 'date',
		'order'       => 'DESC',
	] );
}

/**
 * Получить ссылку на страницу со списком постов (блога)
 *
 * @return string
 */
function get_blog_page_url(): string {
	$page_for_posts = get_option( 'page_for_posts' );

	if ( $page_for_posts ) {
		return get_permalink( $page_for_posts );
	}

	return home_url( '/' );
}


/**
 * Возвращает текущий номер страницы (page)
 *
 * @return int
 */
function tb457_get_page_number(): int {
	if ( get_query_var( 'paged' ) ) {
		return (int) get_query_var( 'paged' );
	}

	if ( get_query_var( 'page' ) ) {
		return (int) get_query_var( 'page' );
	}

	return 1;
}

/**
 * Выводит HTML пагинации
 *
 * @param int $total_pages Общее количество страниц
 */
function tb457_render_pagination( int $page, int $total_pages, ?string $base = null ): void {
	if ( $total_pages <= 1 ) {
		return;
	}

	$base = trailingslashit( $base );   // на случай если нет / в конце

	$links = paginate_links( [
		'base'      => $base . "%_%",
		'format'    => '?page=%#%',
		'current'   => $page,
		'total'     => $total_pages,
		'prev_text' => '&laquo;',
		'next_text' => '&raquo;',
		'type'      => 'array',
	] );

	if ( empty( $links ) ) {
		return;
	}

	echo '<nav id="catalogPagination" aria-label="Навигация по страницам">';
	echo '<ul class="pagination justify-content-center">';

	foreach ( $links as $link ) {
		$is_active = str_contains( $link, 'current' );
		$link      = str_replace( 'page-numbers', 'page-link', $link );

		if ( $is_active ) {
			echo '<li class="page-item active">' . $link . '</li>';
		} elseif ( str_contains( $link, 'dots' ) ) {
			echo '<li class="page-item disabled">' . $link . '</li>';
		} else {
			echo '<li class="page-item">' . $link . '</li>';
		}
	}

	echo '</ul>';
	echo '</nav>';
}

