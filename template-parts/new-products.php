<?php

$products = tb457_get_latest_products( 4 );

?>

<section class="section" aria-labelledby="newProductsTitle">
    <div class="section__inner container">
        <h2 class="section__title" id="newProductsTitle">Новинки</h2>
        <div class="new-products">
			<?php get_template_part( 'template-parts/product-slider', null, array(
				'products' => $products,
			) ); ?>
        </div>
    </div>
</section>