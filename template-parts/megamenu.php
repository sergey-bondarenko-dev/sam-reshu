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
        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor"
             class="bi bi-list" viewBox="0 0 16 16">
            <path fill-rule="evenodd" d="M2.5 12a.5.5 0 0 1 .5-.5h10a.5.5 0 0 1 0 1H3a.5.5 0 0 1-.5-.5m0-4a.5.5 0 0 1 .5-.5h10a.5.5 0 0 1 0 1H3a.5.5 0 0 1-.5-.5m0-4a.5.5 0 0 1 .5-.5h10a.5.5 0 0 1 0 1H3a.5.5 0 0 1-.5-.5"/>
        </svg>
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
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                             class="bi bi-chevron-right d-none d-lg-inline" viewBox="0 0 16 16">
                            <path fill-rule="evenodd" d="M4.646 1.646a.5.5 0 0 1 .708 0l6 6a.5.5 0 0 1 0 .708l-6 6a.5.5 0 0 1-.708-.708L10.293 8 4.646 2.354a.5.5 0 0 1 0-.708"/>
                        </svg>
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                             class="bi bi-chevron-down d-inline d-lg-none" viewBox="0 0 16 16">
                            <path fill-rule="evenodd" d="M1.646 4.646a.5.5 0 0 1 .708 0L8 10.293l5.646-5.647a.5.5 0 0 1 .708.708l-6 6a.5.5 0 0 1-.708 0l-6-6a.5.5 0 0 1 0-.708"/>
                        </svg>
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
