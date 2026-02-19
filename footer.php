<footer class="footer">
    <div class="footer__inner container">
        <div class="footer__column">
            <div class="footer__logo">
				<?php echo tb457_logo(); ?>
            </div>
            <div class="footer__text">
                <p><?php echo tb457_requisites(); ?></p>
                <p>
                    <b>Адрес:</b><br>
					<?php echo tb457_address( false ); ?>
                </p>
                <p>
                    <b>Время работы:</b><br>
					<?php echo tb457_work_time(); ?>
                </p>
            </div>
        </div>
        <div class="footer__column">
            <div class="footer__column-body">
                <div class="footer__column-title">
                    Навигация
                </div>
				<?php echo wp_nav_menu( array(
					'theme_location'  => FOOTER_MENU_LOCATION,
					'container'       => 'nav',
					'container_class' => 'footer__navigation',
					'menu_class'      => 'footer__navigation-list',
				) ); ?>
            </div>
        </div>
        <div class="footer__column">
            <div class="footer__column-body">
                <div class="footer__column-title">
                    Каталог
                </div>
				<?php echo tb457_wc_category_nav(
					'footer__navigation',
					'footer__navigation-list',
					'footer__navigation-item',
				); ?>
            </div>
        </div>
        <div class="footer__column">
            <div class="footer__links">
				<?php echo tb457_footer_links( 'footer__link' ); ?>
            </div>
        </div>
    </div>
</footer>

<?php echo "</div>" ?><!-- #page -->

<?php get_template_part( 'template-parts/rental-modal' ); ?>
<?php wp_footer(); ?>

<?php echo "</body>" ?>
<?php echo "</html>" ?>
