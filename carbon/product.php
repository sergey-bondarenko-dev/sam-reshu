<?php

use Carbon_Fields\Container;
use Carbon_Fields\Field;

add_action( 'carbon_fields_register_fields', function () {
	Container::make( 'post_meta', 'Доп. поля товара' )
	         ->where( 'post_type', '=', 'product' )
	         ->add_fields( [
		         Field::make_select( 'tb457_price_type', 'Тип цены' )
		              ->set_options( [
			              'regular' => 'Обычная',
			              'per_day' => 'За сутки',
		              ] )
		              ->set_default_value( 'per_day' )
		              ->set_help_text( 'Выберите, как будет отображаться цена товара' ),

		         Field::make_rich_text( 'tb457_extra_description', 'Доп. описание' ),
	         ] );
} );

function tb457_product_extra_description( ?int $postId = null ): string {
	if ( ! $postId ) {
		$postId = get_the_ID();
	}

	$extra_desc = tb457_get_post_meta( $postId, 'tb457_extra_description' );

	if ( $extra_desc ) {
		return '<div class="product-extra-description">' .
		       html_entity_decode( $extra_desc ) .
		       '</div>';
	}

	return '';
}
