<?php
/**
 * @noinspection HtmlRequiredTitleElement
 * @noinspection HtmlRequiredLangAttribute
 */

?>

<!DOCTYPE HTML>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">

	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<div id="page">

    <header class="header">
        <div class="header__inner container">
            <a href="<?php echo home_url(); ?>" class="header__logo" aria-label="Перейти на главную страницу"
               title="Перейти на главную страницу">
				<?php echo tb457_logo(); ?>
            </a>
            <div class="header__body">
                <div class="header__details">
                    <div class="header__details-group icon-text">
                        <div class="icon-text__icon">
                            <i class="bi bi-geo-alt-fill"></i>
                        </div>
                        <div class="icon-text__text">
							<?php echo tb457_address(); ?>
                        </div>
                    </div>
                    <div class="header__details-group icon-text">
                        <div class="icon-text__icon">
                            <i class="bi bi-clock-fill"></i>
                        </div>
                        <div class="icon-text__text">
							<?php echo tb457_work_time(); ?>
                        </div>
                    </div>
                    <div class="header__details-group icon-text">
                        <div class="icon-text__icon">
                            <i class="bi bi-telephone-fill"></i>
                        </div>
                        <div class="icon-text__text">
							<?php echo tb457_phones(); ?>
                        </div>
                    </div>
                </div>
                <div class="header__soc1als">
					<?php echo tb457_socials( 'header__soc1als-link' ); ?>
                </div>
            </div>
        </div>
    </header>
	<?php get_template_part( 'template-parts/navigation' ); ?>
