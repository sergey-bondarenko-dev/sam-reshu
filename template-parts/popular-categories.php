<?php

$categories = tb457_get_popular_categories();

?>

<section class="section" aria-labelledby="popularCategoriesTitle">
    <div class="section__inner container">
        <h2 class="section__title" id="popularCategoriesTitle">Популярные категории</h2>
        <div class="popular-categories">
            <ul class="popular-categories__list">
				<?php foreach ( $categories as $category ):
					$title = $category->name;
					$link = get_term_link( $category );
					$thumbnail_id = get_term_meta( $category->term_id, 'thumbnail_id', true );
					?>
                    <li class="popular-categories__item">
                        <a href="<?php echo $link; ?>" class="popular-categories__item-image"
                           aria-label="<?php echo esc_attr( $title ); ?>" title="<?php echo esc_attr( $title ); ?>">
							<?php echo wp_get_attachment_image( $thumbnail_id, [ 250, 250 ] ); ?>
                        </a>
                        <h3 class="popular-categories__item-title">
                            <a href="<?php echo $link; ?>">
								<?php echo esc_html( $title ); ?>
                            </a>
                        </h3>
                        <a class="popular-categories__item-link" href="<?php echo $link; ?>">Подробнее+</a>
                    </li>
				<?php endforeach; ?>
            </ul>
        </div>
    </div>
</section>