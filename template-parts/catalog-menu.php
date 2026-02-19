<?php

$categories = get_terms( [
	'taxonomy'   => 'product_cat',
	'hide_empty' => false,
	'parent'     => 0,
	'orderby'    => 'menu_order',
	'order'      => 'ASC',
] );

if ( empty( $categories ) || is_wp_error( $categories ) ) {
	return;
}

$shop_url   = wc_get_page_permalink( 'shop' );
$current_id = get_queried_object_id();

?>

<nav class="catalog-menu d-none d-lg-block" aria-label="Категории каталога">
    <div class="accordion" id="catalogVerticalAccordion">

        <!-- Ссылка на все категории -->
        <div class="accordion-item border-0">
            <a href="<?php echo esc_url( $shop_url ); ?>"
               class="list-group-item list-group-item-action fw-semibold">
                Все категории
            </a>
        </div>

		<?php foreach ( $categories as $index => $cat ) :
			if ( $cat->slug === 'misc' ) {
				continue;
			}

			$children = get_terms( [
				'taxonomy'   => 'product_cat',
				'hide_empty' => false,
				'parent'     => $cat->term_id,
				'orderby'    => 'menu_order',
				'order'      => 'ASC',
			] );

			$is_current  = is_tax( 'product_cat', $cat->term_id );
			$is_ancestor = term_is_ancestor_of( $cat->term_id, $current_id, 'product_cat' );
			$is_active   = $is_current || $is_ancestor;

			$collapse_id = 'collapseCat' . $index;
			?>
            <div class="accordion-item border-0">

				<?php if ( ! empty( $children ) ) : ?>
                    <h2 class="accordion-header d-flex align-items-center justify-content-between gap-2 h6"
                        id="heading-<?php echo esc_attr( $cat->term_id ); ?>">
                        <a href="<?php echo esc_url( get_term_link( $cat ) ); ?>"
                           class="text-decoration-none fw-semibold py-2 flex-grow-1<?php echo $is_active ? ' is-active' : ''; ?>">
							<?php echo esc_html( $cat->name ); ?>
                        </a>
                        <button class="accordion-button collapsed flex-shrink-0 p-0 bg-transparent shadow-none border-0 w-auto"
                                type="button"
                                data-bs-toggle="collapse"
                                data-bs-target="#<?php echo esc_attr( $collapse_id ); ?>"
                                aria-expanded="<?php echo $is_active ? 'true' : 'false'; ?>"
                                aria-controls="<?php echo esc_attr( $collapse_id ); ?>">
                            <span class="accordion-icon"></span>
                        </button>
                    </h2>
                    <div id="<?php echo esc_attr( $collapse_id ); ?>"
                         class="accordion-collapse collapse <?php echo $is_active ? 'show' : ''; ?>"
                         data-bs-parent="#catalogVerticalAccordion">
                        <div class="accordion-body py-2 ps-4">
                            <ul class="list-unstyled mb-0">
								<?php foreach ( $children as $child ) : ?>
                                    <li>
                                        <a href="<?php echo esc_url( get_term_link( $child ) ); ?>"
                                           class="d-block py-1 small text-decoration-none<?php echo is_tax( 'product_cat',
											   $child->term_id ) ? ' fw-bold is-active' : ''; ?>">
											<?php echo esc_html( $child->name ); ?>
                                        </a>
                                    </li>
								<?php endforeach; ?>
                            </ul>
                        </div>
                    </div>

				<?php else : ?>
                    <h2 class="accordion-header h6">
                        <a href="<?php echo esc_url( get_term_link( $cat ) ); ?>"
                           class="d-block py-2 text-decoration-none fw-semibold<?php echo $is_active ? ' is-active' : ''; ?>">
							<?php echo esc_html( $cat->name ); ?>
                        </a>
                    </h2>
				<?php endif; ?>

            </div>
		<?php endforeach; ?>
    </div>
</nav>
