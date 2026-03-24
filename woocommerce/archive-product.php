<?php

get_header();

global $wp_query;

do_action( 'woocommerce_before_main_content' );
do_action( 'woocommerce_shop_loop_header' );

ob_start();
do_action( 'woocommerce_archive_description' );
$description = ob_get_clean();


$term = get_queried_object();
if ( $term instanceof WP_Term && 'product_cat' === $term->taxonomy ) {
	$contacts = tb457_get_theme_contacts();
	$schema   = tb457_get_category_schema( $term, $contacts, wp_list_pluck( $wp_query->posts, 'ID' ) );
	tb457_render_schema( $schema );
}

?>

<div class="page__inner container">
    <div class="page__body">
        <div class="catalog">
            <div class="catalog__sidebar">
				<?php get_template_part( 'template-parts/catalog-menu' ); ?>
				<?php do_action( 'woocommerce_sidebar' ); ?>
            </div>
            <div class="catalog__body">
				<?php

				if ( woocommerce_product_loop() ) {
					?>

                    <div class="catalog__cheeps">
						<?php do_action( 'woocommerce_cheeps' ); ?>
                    </div>

                    <div class="catalog__sort-wrapper">
						<?php do_action( 'woocommerce_before_shop_loop' ); ?>
                    </div>

					<?php

					woocommerce_product_loop_start();

					if ( wc_get_loop_prop( 'total' ) ) {
						while ( have_posts() ) {
							the_post();

							do_action( 'woocommerce_shop_loop' );

							wc_get_template_part( 'content', 'product' );
						}
					}

					woocommerce_product_loop_end();
					do_action( 'woocommerce_after_shop_loop' );
				} else {
					do_action( 'woocommerce_no_products_found' );
				}
				?>
            </div> <!-- .catalog__body -->
            <div class="catalog__loading">
                <div class="spinner-border" role="status">
                    <span class="visually-hidden">Загрузка...</span>
                </div>
            </div>
        </div> <!-- .catalog -->
    </div> <!-- .page__body -->
</div> <!-- .page__inner -->
<?php if ( $description ): ?>
    <div class="page__footer">
        <div class="page__footer-title h2 container">
            Описание
        </div>
        <div class="page__footer-body container">
			<?php do_action( 'woocommerce_archive_description' ); ?>
        </div>
    </div>
<?php endif; ?>

<?php

do_action( 'woocommerce_after_main_content' );
get_footer( 'shop' );

?>
