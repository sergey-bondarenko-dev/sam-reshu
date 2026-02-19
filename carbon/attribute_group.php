<?php

use Carbon_Fields\Container;
use Carbon_Fields\Field;

add_action( 'carbon_fields_register_fields', function () {
	Container::make( 'term_meta', 'Доп. поля группы' )
	         ->where( 'term_taxonomy', '=', 'attribute_group' )
	         ->add_fields( [
		         Field::make( 'image', 'image', 'Изображение группы' ),
	         ] );
} );
