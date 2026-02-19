<?php

/**
 * @var array{
 *     products: WC_Product[]
 * } $args
 */

$products = $args['products'] ?? array();

?>

<?php if ( count( $products ) === 0 ): ?>
    <div class="h2 text-center">Товаров нет...</div>
<?php else: ?>
    <ul class="product-list">
		<?php foreach ( $products as $product ): ?>
            <li class="product-list__item">
				<?php get_template_part( 'template-parts/product-item', null, array(
					'product' => $product
				) ); ?>
            </li>
		<?php endforeach; ?>
    </ul>
<?php endif; ?>