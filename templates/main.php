<?php

/**
 * Template Name: Главная
 */

get_header();

ob_start();
the_content();
$the_content = ob_get_clean();

?>

<main class="content">
	<?php get_template_part( 'template-parts/hero' ); ?>
	<?php get_template_part( 'template-parts/popular-categories' ); ?>
	<?php get_template_part( 'template-parts/new-products' ); ?>
	<?php get_template_part( 'template-parts/popular-products' ); ?>
	<?php get_template_part( 'template-parts/faq' ); ?>
	<?php get_template_part( 'template-parts/last-blog-items' ); ?>
	<?php get_template_part( 'template-parts/partners' ); ?>
	<?php if ( $the_content ): ?>
        <section class="section">
            <div class="section__inner container">
				<?php echo $the_content; ?>
            </div>
        </section>
	<?php endif; ?>
</main>

<?php get_footer(); ?>
