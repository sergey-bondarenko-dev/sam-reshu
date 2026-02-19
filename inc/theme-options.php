<?php /** @noinspection HtmlUnknownTarget */

use Carbon_Fields\Field;
use Carbon_Fields\Container;

add_action( 'carbon_fields_register_fields', 'tb457_attach_theme_options' );
function tb457_attach_theme_options(): void {
	Container::make_theme_options( 'Настройки темы' )
	         ->add_tab( 'Общие', array(
		         Field::make_image( 'logo', 'Логотип' )
		              ->set_value_type( 'id' )
		              ->set_help_text( 'Рекомендуемый размер логотипа - 100х100, формат - svg' ),
		         Field::make_textarea( 'reqs', 'Реквизиты' )->set_width( 50 ),
		         Field::make_textarea( 'address', 'Адрес' )->set_width( 50 ),
		         Field::make_textarea( 'work_time', 'Время работы' ),
		         Field::make_complex( 'phones', 'Телефоны' )
		              ->add_fields( array(
			              Field::make_text( 'phone', 'Телефон' )
		              ) )
		              ->set_layout( 'tabbed-vertical' )
		              ->set_header_template( '<%- phone %>' ),
		         Field::make_complex( 'socials', 'Соц. сети' )
		              ->add_fields( array(
			              Field::make_text( 'link', 'Ссылка' ),
			              Field::make_image( 'icon_id', 'Иконка' )
			                   ->set_value_type( 'id' ),
			              Field::make_text( 'label', 'Название' )
		              ) )
		              ->set_layout( 'tabbed-vertical' )
		              ->set_header_template( '<%- label %>' ),
	         ) )
	         ->add_tab( 'Подвал', array(
		         Field::make_complex( 'links', 'Ссылки' )
		              ->add_fields( array(
			              Field::make_text( 'link', 'Ссылка' ),
			              Field::make_image( 'icon_id', 'Иконка' )
			                   ->set_value_type( 'id' ),
			              Field::make_text( 'label', 'Название' )
		              ) )
		              ->set_layout( 'tabbed-vertical' )
		              ->set_header_template( '<%- label %>' )
	         ) )
	         ->add_tab( 'Дополнительно', array(
		         Field::make_text( 'org_name', 'Название организации' )
		              ->set_width( 50 ),
		         Field::make_text( 'org_city', 'Город' )
		              ->set_width( 50 ),
		         Field::make_text( 'org_country', 'Код страны (например, BY)' )
		              ->set_width( 50 )
		              ->set_default_value( 'BY' ),
		         Field::make_text( 'org_email', 'Email организации' )
		              ->set_width( 50 )
		              ->set_default_value( 'info@samreshu.by' ),
		         Field::make_text( 'brand_name', 'Название бренда' )
		              ->set_width( 50 )
		              ->set_default_value( 'СамРешу' )
	         ) );
}

function tb457_logo( string $class_name = '' ): string {
	$logo_id = tb457_get_theme_option( 'logo' );

	return wp_get_attachment_image( $logo_id, [ 100, 100 ], false, array(
		'class'    => $class_name,
		'sizes'    => '100px',
		'decoding' => 'async',
		'loading'  => 'eager',
	) );
}

function tb457_requisites( bool $br = true ): string {
	return $br ?
		nl2br( tb457_get_theme_option( 'reqs' ) ) :
		tb457_get_theme_option( 'reqs' );
}

function tb457_address( bool $br = true ): string {
	return $br ?
		nl2br( tb457_get_theme_option( 'address' ) ) :
		tb457_get_theme_option( 'address' );
}

function tb457_work_time( bool $br = true ): string {
	return $br ?
		nl2br( tb457_get_theme_option( 'work_time' ) ) :
		tb457_get_theme_option( 'work_time' );
}

function tb457_phones( int $limit = 0 ): string {
	$phones = tb457_get_theme_option( 'phones' );
	$phones = array_map( fn( $phone ) => $phone['phone'], $phones );

	$html = '';
	foreach ( $phones as $index => $phone ) {
		if ( $limit > 0 && $index > $limit - 1 ) {
			break;
		}
		$html .= sprintf( "<a href='tel:%s'>%s</a>\n", preg_replace( "/\D+/", '', $phone ), $phone );
	}

	return $html;
}

function tb457_socials( string $class_name = '' ): string {
	$socials = tb457_get_theme_option( 'socials' );

	$html = '';
	foreach ( $socials as $social ) {
		$icon_id = intval( $social['icon_id'] ?? 0 );
		if ( ! $icon_id ) {
			continue;
		}

		$icon = wp_get_attachment_image( $icon_id, array( 44, 44 ), false, array(
			'alt'      => '',
			'sizes'    => '44px',
			'loading'  => 'lazy',
			'decoding' => 'async',
		) );

		if ( ! $icon ) {
			continue;
		}

		$html .= sprintf(
			"
					<a href='%s' class='%s' aria-label='%s' title='%s'>
						%s
					</a>\n",
			esc_url( $social['link'] ),
			esc_attr( $class_name ),
			esc_attr( $social['label'] ),
			esc_attr( $social['label'] ),
			$icon
		);
	}

	return $html;
}

function tb457_footer_links( string $class_name = '' ): string {
	$links = tb457_get_theme_option( 'links' );

	$html = '';
	foreach ( $links as $link ) {
		$html .= sprintf(
			"
					<a href='%s' class='%s' aria-label='%s' title='%s'>%s</a>\n",
			$link['link'],
			$class_name,
			$link['label'],
			$link['label'],
			wp_get_attachment_image( $link['icon_id'], 'full', false, array(
				'loading'  => 'lazy',
				'decoding' => 'async',
			) )
		);
	}

	return $html;
}
