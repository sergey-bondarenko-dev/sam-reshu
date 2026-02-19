<?php

use Carbon_Fields\Carbon_Fields;
use Carbon_Fields\Field;
use Carbon_Fields\Container;

require_once __DIR__ . '/vendor/autoload.php';
require_once __DIR__ . '/inc/carbon-cache.php';
require_once __DIR__ . '/inc/theme-assets.php';
require_once __DIR__ . '/inc/theme-options.php';
require_once __DIR__ . '/inc/theme-setup.php';
require_once __DIR__ . '/inc/wp-helpers.php';
require_once __DIR__ . '/inc/wc-helpers.php';
require_once __DIR__ . '/inc/wc-hooks.php';
require_once __DIR__ . '/inc/schema.php';

require_once __DIR__ . '/inc/ajax/fetch-products.php';

require_once __DIR__ . '/carbon/carbon.php';

add_action( 'after_setup_theme', 'tb457_load' );
function tb457_load(): void {
	Carbon_Fields::boot();
}


add_action( 'carbon_fields_register_fields', 'crb_attach_post_options' );
function crb_attach_post_options(): void {
	Container::make( 'post_meta', __( 'Section Options' ) )
	         ->where( 'post_type', '=', 'page' )
	         ->where( 'post_template', '=', 'templates/section-based.php' )
	         ->add_fields( array(
		         Field::make( 'complex', 'crb_sections', 'Sections' )
		              ->add_fields( 'hero', 'Hero Section', array(
			              Field::make( 'text', 'title', 'Заголовок' ),
			              Field::make( 'text', 'subtitle', 'Подзаголовок' ),
			              Field::make( 'image', 'background', 'Фон' )
			                   ->set_value_type( 'url' ),
			              Field::make( 'select', 'alignment', 'Выравнивание' )
			                   ->add_options( array(
				                   'left'   => 'Слева',
				                   'center' => 'По центру',
				                   'right'  => 'Справа',
			                   ) ),
			              Field::make( 'text', 'button_text', 'Текст кнопки' ),
			              Field::make( 'text', 'button_url', 'Ссылка кнопки' ),
		              ) )

			         // Our first group will be a simple rich text field
			          ->add_fields( 'text', 'Text', array(
				         Field::make( 'rich_text', 'text', 'Text' ),
			         ) )

			         // Second group will be a list of files for users to download
			          ->add_fields( 'file_list', 'File List', array(
				         Field::make( 'complex', 'files', 'Files' )
				              ->add_fields( array(
					              Field::make( 'file', 'file', 'File' ),
				              ) ),
			         ) )

			         // Third group will be a list of manually selected posts
			         // used as a simple curated "Related posts" listing
			          ->add_fields( 'related_posts', 'Related Posts', array(
				         Field::make( 'association', 'posts', 'Posts' )
				              ->set_types( array(
					              array(
						              'type'      => 'post',
						              'post_type' => 'post',
					              ),
				              ) ),
			         ) ),
	         ) );
}
