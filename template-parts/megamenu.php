<?php

/** @var WP_Term[] $categories */
$categories = get_terms( [
	'taxonomy'   => 'product_cat',
	'hide_empty' => false,
	'parent'     => 0,
] );

?>

<div class="megamenu dropdown">
    <button class="megamenu__toggle button button--transparent" type="button"
            data-bs-toggle="dropdown" aria-expanded="false" data-bs-auto-close="outside">
        <i class="bi bi-list"></i>
        <span>Категории</span>
    </button>
    <ul class="megamenu__list dropdown-menu shadow">
        <li class="megamenu__item">
            <a href="<?php echo tb457_get_catalog_link(); ?>">
                Все инструменты </a>
        </li>
		<?php foreach ( $categories as $category ):
			if ( $category->slug === 'misc' ) {
				continue;
			}

			$item_class_name = "megamenu__item";

			$subcategories = get_terms( [
				'taxonomy'   => 'product_cat',
				'hide_empty' => false,
				'parent'     => $category->term_id,
			] );

			$has_children = ! empty( $subcategories );

			if ( $has_children ) {
				$item_class_name .= " dropend";
			}

			?>

            <li class="<?php echo esc_attr( $item_class_name ); ?>">
                <a href="<?php echo esc_url( get_term_link( $category ) ) ?>">
					<?php echo esc_html( $category->name ); ?>
                </a>
				<?php if ( $has_children ): ?>
                    <button type="button" class="megamenu__dropdown-toggle-button" data-bs-toggle="dropdown"
                            aria-expanded="false" data-bs-auto-close="outside">
                        <i class="bi bi-chevron-right d-none d-lg-inline"></i>
                        <i class="bi bi-chevron-down d-inline d-lg-none"></i>
                    </button>
                    <ul class="megamenu__list megamenu__list--submenu dropdown-menu">
						<?php foreach ( $subcategories as $subcategory ): ?>
                            <li class="megamenu__item">
                                <a href="<?php echo esc_url( get_term_link( $subcategory ) ) ?>">
									<?php echo esc_html( $subcategory->name ); ?>
                                </a>
                            </li>
						<?php endforeach; ?>
                    </ul>
				<?php endif; ?>
            </li>

		<?php endforeach; ?>
    </ul>
</div>