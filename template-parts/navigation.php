<nav class="navigation">
    <div class="navigation__inner container">
        <div class="navigation__offcanvas offcanvas-lg offcanvas-end" tabindex="-1" id="navigationCanvas"
             aria-labelledby="navigationCanvasTitle" data-bs-theme="dark">
            <div class="offcanvas-header">
                <h5 class="offcanvas-title" id="navigationCanvasTitle">Меню</h5>
                <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"
                        data-bs-target="#navigationCanvas"></button>
            </div>
            <div class="navigation__offcanvas-body offcanvas-body">
				<?php get_template_part( 'template-parts/megamenu' ); ?>
				<?php wp_nav_menu( [
					'theme_location'  => HEADER_MENU_LOCATION,
					'container'       => 'div',
					'container_class' => 'navigation__menu',
					'menu_class'      => 'navigation__menu-list',
					'depth'           => 1,
				] ) ?>
                <div class="navigation__offcanvas-footer">
                    <div class="navigation__details">
                        <div class="navigation__details-group icon-text">
                            <div class="icon-text__icon">
                                <i class="bi bi-geo-alt-fill"></i>
                            </div>
                            <div class="icon-text__text">
								<?php echo tb457_address(); ?>
                            </div>
                        </div>
                        <div class="navigation__details-group icon-text">
                            <div class="icon-text__icon">
                                <i class="bi bi-clock-fill"></i>
                            </div>
                            <div class="icon-text__text">
								<?php echo tb457_work_time(); ?>
                            </div>
                        </div>
                        <div class="navigation__details-group icon-text">
                            <div class="icon-text__icon">
                                <i class="bi bi-telephone-fill"></i>
                            </div>
                            <div class="icon-text__text">
								<?php echo tb457_phones(); ?>
                            </div>
                        </div>
                    </div>
                    <div class="navigation__soc1als">
						<?php echo tb457_socials( 'footer__soc1als-link' ); ?>
                    </div>
                </div>
            </div>
        </div>
        <div class="navigation__mobile">
            <div class="icon-text">
                <div class="icon-text__icon">
                    <i class="bi bi-telephone-fill"></i>
                </div>
                <div class="icon-text__text">
					<?php echo tb457_phones( 1 ); ?>
                </div>
            </div>
            <button class="button button--square" type="button" aria-label="Открыть меню" title="Открыть меню"
                    data-bs-toggle="offcanvas" data-bs-target="#navigationCanvas">
                <i class="bi bi-list"></i>
            </button>
        </div>
    </div>
</nav>