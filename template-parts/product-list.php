<?php

/**
 * @var array{
 *     products: WC_Product[]
 * } $args
 */

$products = $args['products'] ?? array();
$image_sizes = '(max-width: 575.98px) calc(100vw - 1.5rem), (max-width: 767.98px) 262px, (max-width: 991.98px) 229px, (max-width: 1199.98px) 309px, (max-width: 1399.98px) 273px, 318px';

?>

<?php if ( count( $products ) === 0 ): ?>
    <div class="h2 text-center">Товаров нет...</div>
<?php else: ?>
    <ul class="product-list">
		<?php foreach ( $products as $product ): ?>
            <li class="product-list__item">
				<?php get_template_part( 'template-parts/product-item', null, array(
					'product'     => $product,
					'image_sizes' => $image_sizes,
				) ); ?>
            </li>
		<?php endforeach; ?>
    </ul>
<?php endif; ?>
