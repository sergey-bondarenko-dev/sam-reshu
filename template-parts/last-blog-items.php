<?php

$posts = tb457_get_latest_posts( 3 );

?>


<section class="section" aria-labelledby="lastBlogItemsTitle">
    <div class="section__inner container">
        <h2 class="section__title" id="lastBlogItemsTitle">Полезная информация</h2>
        <div class="last-blog-items">
			<?php get_template_part( 'template-parts/blog-slider', null, array(
				'posts' => $posts,
			) ); ?>
            <a href="<?php echo get_blog_page_url(); ?>" class="last-blog-items__more-link button">
                Смотреть все
            </a>
        </div>
    </div>
</section>