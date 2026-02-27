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
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                                     class="bi bi-geo-alt-fill" viewBox="0 0 16 16">
                                    <path d="M8 16s6-5.686 6-10A6 6 0 0 0 2 6c0 4.314 6 10 6 10m0-7a3 3 0 1 1 0-6 3 3 0 0 1 0 6"/>
                                </svg>
                            </div>
                            <div class="icon-text__text">
								<?php echo tb457_address(); ?>
                            </div>
                        </div>
                        <div class="navigation__details-group icon-text">
                            <div class="icon-text__icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                                     class="bi bi-clock-fill" viewBox="0 0 16 16">
                                    <path d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0M8 3.5a.5.5 0 0 0-1 0V9a.5.5 0 0 0 .252.434l3.5 2a.5.5 0 0 0 .496-.868L8 8.71z"/>
                                </svg>
                            </div>
                            <div class="icon-text__text">
								<?php echo tb457_work_time(); ?>
                            </div>
                        </div>
                        <div class="navigation__details-group icon-text">
                            <div class="icon-text__icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                                     class="bi bi-telephone-fill" viewBox="0 0 16 16">
                                    <path fill-rule="evenodd" d="M1.885.511a1.745 1.745 0 0 1 2.61.163L6.29 2.98c.329.423.445.974.315 1.494l-.547 2.19a.68.68 0 0 0 .178.643l2.457 2.457a.68.68 0 0 0 .644.178l2.189-.547a1.75 1.75 0 0 1 1.494.315l2.306 1.794c.829.645.905 1.87.163 2.611l-1.034 1.034c-.74.74-1.846 1.065-2.877.702a18.6 18.6 0 0 1-7.01-4.42 18.6 18.6 0 0 1-4.42-7.009c-.362-1.03-.037-2.137.703-2.877z"/>
                                </svg>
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
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor"
                         class="bi bi-telephone-fill" viewBox="0 0 16 16">
                        <path fill-rule="evenodd" d="M1.885.511a1.745 1.745 0 0 1 2.61.163L6.29 2.98c.329.423.445.974.315 1.494l-.547 2.19a.68.68 0 0 0 .178.643l2.457 2.457a.68.68 0 0 0 .644.178l2.189-.547a1.75 1.75 0 0 1 1.494.315l2.306 1.794c.829.645.905 1.87.163 2.611l-1.034 1.034c-.74.74-1.846 1.065-2.877.702a18.6 18.6 0 0 1-7.01-4.42 18.6 18.6 0 0 1-4.42-7.009c-.362-1.03-.037-2.137.703-2.877z"/>
                    </svg>
                </div>
                <div class="icon-text__text">
					<?php echo tb457_phones( 1 ); ?>
                </div>
            </div>
            
            <div class="d-flex gap-2">
                <button class="button button--square button--light d-block d-md-none" type="button" 
                    aria-label="Открыть поисковое меню" title="Открыть поисковое меню"
                    data-bs-toggle="collapse"
                    data-bs-target="#mobileSearch"
                    aria-controls="mobileSearch"
                    aria-expanded="false">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" 
                         class="bi bi-search" viewBox="0 0 16 16"
                         style="margin-bottom: 4px;">
                        <path d="M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001q.044.06.098.115l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85a1 1 0 0 0-.115-.1zM12 6.5a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0"/>
                    </svg>
                </button>
                <button class="button button--square" type="button" aria-label="Открыть меню" title="Открыть меню"
                        data-bs-toggle="offcanvas" data-bs-target="#navigationCanvas">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor"
                        class="bi bi-list" viewBox="0 0 16 16">
                        <path fill-rule="evenodd" d="M2.5 12a.5.5 0 0 1 .5-.5h10a.5.5 0 0 1 0 1H3a.5.5 0 0 1-.5-.5m0-4a.5.5 0 0 1 .5-.5h10a.5.5 0 0 1 0 1H3a.5.5 0 0 1-.5-.5m0-4a.5.5 0 0 1 .5-.5h10a.5.5 0 0 1 0 1H3a.5.5 0 0 1-.5-.5"/>
                    </svg>
                </button>
            </div>            
        </div>
        <div class="navigation__search collapse d-md-none" id="mobileSearch">
            <?= do_shortcode('[ivory-search id="150" title="Custom Search Form"]'); ?>
        </div>
    </div>
</nav>
