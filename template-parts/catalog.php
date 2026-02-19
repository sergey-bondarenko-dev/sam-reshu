<?php

extract( $args );

/**
 * @var WC_Product[] $products
 * @var int $page
 * @var int $total_pages
 * @var int $total
 * @var int $per_page
 */

?>

<div class="catalog" id="catalog">
    <div class="catalog__sidebar"></div>
    <div class="catalog__body">
        <div class="catalog__header d-flex justify-content-between align-items-center">
			<?php tb457_render_products_count( $page, $per_page, $total ); ?>
			<?php tb457_render_sorting_select(); ?>
        </div>

		<?php get_template_part( 'template-parts/product-list', null, [
			'products' => $products,
		] ); ?>

		<?php tb457_render_pagination( $page, $total_pages ); ?>
    </div>
    <div class="catalog__loading" id="catalogLoading" hidden="">
        <div class="spinner-border" role="status">
            <span class="visually-hidden">Загрузка...</span>
        </div>
    </div>
</div>