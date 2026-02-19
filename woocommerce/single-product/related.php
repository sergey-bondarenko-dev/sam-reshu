<?php

global $product;

$related_ids = wc_get_related_products( $product->get_id(), 8 );

if ( empty( $related_ids ) ) {
	return;
}

$related_products = array_map( 'wc_get_product', $related_ids );

?>

<section class="section" aria-labelledby="relatedProductsTitle">
    <div class="section__inner container">
        <h2 class="section__title" id="relatedProductsTitle">Похожие товары</h2>

        <div class="related-products">
			<?php
			get_template_part( 'template-parts/product-slider', null, [
				'products' => $related_products,
			] );
			?>
        </div>
    </div>
</section>
