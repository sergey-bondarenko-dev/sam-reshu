<?php get_header(); ?>

    <main class="content page">
        <div class="page__header">
            <h1 class="page__title container">
				<?php the_title(); ?>
            </h1>
        </div>
        <div class="page__inner container">
            <div class="page__body">
				<?php get_template_part( 'template-parts/product-list' ); ?>
            </div>
        </div>
    </main>

<?php get_footer();
