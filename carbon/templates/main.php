<?php

use Carbon_Fields\Container;
use Carbon_Fields\Field;

add_action( 'carbon_fields_register_fields', function () {
	Container::make_post_meta( 'Настройки главной страницы' )
	         ->where( 'post_template', '=', 'templates/main.php' )
	         ->add_tab( "Hero-слайдер", array(
		         Field::make_separator( 'hero_slider_settings_sep', 'Настройки слайдера' ),

		         Field::make_checkbox( 'hero_autoplay', 'Автопрокрутка' )
		              ->set_help_text( 'Включить автоматическую смену слайдов' ),

		         Field::make_text( 'hero_autoplay_delay', 'Задержка автопрокрутки (сек)' )
		              ->set_default_value( '5' )
		              ->set_attribute( 'type', 'number' )
		              ->set_attribute( 'min', '1' )
		              ->set_conditional_logic( array(
			              array(
				              'field' => 'hero_autoplay',
				              'value' => true,
			              )
		              ) )
		              ->set_help_text( 'Интервал между сменой слайдов, если автопрокрутка включена' ),

		         Field::make_checkbox( 'hero_loop', 'Бесконечный слайдер' )
		              ->set_help_text( 'После последнего слайда возвращается к первому' ),

		         Field::make_separator( 'hero_slider_slides_sep', 'Слайды' ),

		         Field::make_complex( 'hero_slider', 'Hero-слайдер' )
		              ->set_layout( 'tabbed-horizontal' )
		              ->add_fields( [
			              Field::make( 'text', 'title', 'Заголовок' ),
			              Field::make_select( 'title_tag', 'Уровень заголовка' )
			                   ->set_options( [
				                   'h1' => 'H1',
				                   'h2' => 'H2',
				                   'h3' => 'H3',
				                   'h4' => 'H4',
				                   'h5' => 'H5',
			                   ] )
			                   ->set_default_value( 'h2' ),
			              Field::make( 'textarea', 'description', 'Описание' ),
			              Field::make( 'text', 'button_text', 'Текст кнопки' ),
			              Field::make( 'text', 'button_link', 'Ссылка кнопки' ),
			              Field::make_image( 'background', 'Фоновое изображение' )
			                   ->set_value_type( 'url' ),
			              Field::make_text( 'overlay_opacity', 'Затемнение фона (0–1)' )
			                   ->set_default_value( '0.4' )
			                   ->set_attribute( 'type', 'number' )
			                   ->set_attribute( 'min', '0' )
			                   ->set_attribute( 'max', '1' )
			                   ->set_attribute( 'step', '0.05' )
			                   ->set_help_text( 'Допустимо: 0 … 1, например 0.25, 0.7' ),
		              ] ),
	         ) )
	         ->add_tab( 'Популярные категории', array(
		         Field::make_association( 'popular_categories', 'Популярные категории' )
		              ->set_types( [
			              [
				              'type'     => 'term',
				              'taxonomy' => 'product_cat',
			              ],
		              ] )
		              ->set_help_text( 'Выберите категории, которые нужно отобразить на главной странице в блоке «Популярные категории».' ),
	         ) )
	         ->add_tab( 'Популярные товары', [
		         Field::make_association( 'popular_products', 'Популярные товары' )
		              ->set_types( [
			              [
				              'type'      => 'post',
				              'post_type' => 'product',
			              ],
		              ] )
		              ->set_help_text( 'Выберите товары, которые нужно отобразить в блоке «Популярные товары» на главной странице.' ),
	         ] )
	         ->add_tab( 'FAQ', [
		         Field::make_complex( 'faq_items', 'Вопросы и ответы' )
		              ->set_layout( 'tabbed-horizontal' )
		              ->add_fields( [
			              Field::make_text( 'question', 'Вопрос' ),
			              Field::make_rich_text( 'answer', 'Ответ' ),
		              ] )
		              ->set_help_text( 'Добавьте список вопросов и ответов для блока FAQ на главной странице.' ),
	         ] )
	         ->add_tab( 'Партнёры', [
		         Field::make_complex( 'partners_gallery', 'Галерея партнёров' )
		              ->set_layout( 'tabbed-horizontal' )
		              ->add_fields( [
			              Field::make_image( 'logo', 'Логотип партнёра' )
			                   ->set_value_type( 'id' )
			                   ->set_help_text( 'Загрузите логотип партнёра' ),
			              Field::make_text( 'link', 'Ссылка (необязательно)' )
			                   ->set_help_text( 'Если нужно, укажите ссылку на сайт партнёра' ),
			              Field::make_text( 'label', 'Название (необязательно)' )
			                   ->set_conditional_logic( array(
				                   array(
					                   'field'   => 'link',
					                   'value'   => [ '', null ],
					                   "compare" => "NOT IN"
				                   )
			                   ) )
			                   ->set_help_text( 'Необходимо для доступности.' ),
		              ] )
		              ->set_help_text( 'Добавьте логотипы партнёров, которые будут отображаться на главной странице.' ),
	         ] );
} );

/**
 * Возвращает список слайдов hero-блока для указанной страницы.
 *
 * @param int|null $postId ID страницы (по умолчанию — текущая).
 *
 * @return array{
 *     slides: array<int, array{
 *          title: string,
 *          title_tag: string,
 *          description: string|null,
 *          button_text: string|null,
 *          button_link: string|null,
 *          background: string|null,
 *          overlay_opacity: float
 *      }>,
 *     options: array{
 *          autoplay: bool,
 *          autoplayDelay: int,
 *          loop: bool,
 *     }
 * }
 */
function tb457_get_hero_slides( ?int $postId = null ): array {
	if ( ! $postId ) {
		$postId = get_the_ID();
	}

	$rawSlides = tb457_get_post_meta( $postId, 'hero_slider' );

	if ( empty( $rawSlides ) || ! is_array( $rawSlides ) ) {
		return [];
	}

	$slides = [];

	foreach ( $rawSlides as $data ) {
		$slides[] = [
			'title'           => trim( (string) ( $data['title'] ?? '' ) ),
			'title_tag'       => $data['title_tag'] ?? 'h2',
			'description'     => $data['description'] ?? null,
			'button_text'     => $data['button_text'] ?? null,
			'button_link'     => $data['button_link'] ?? null,
			'background'      => $data['background'] ?? null,
			'overlay_opacity' => max( 0, min( 1, (float) ( $data['overlay_opacity'] ?? 0.4 ) ) ),
		];
	}

	return [
		'slides'  => $slides,
		'options' => [
			'autoplay'      => (bool) tb457_get_post_meta( $postId, 'hero_autoplay' ),
			'autoplayDelay' => (int) tb457_get_post_meta( $postId, 'hero_autoplay_delay' ),
			'loop'          => (bool) tb457_get_post_meta( $postId, 'hero_loop' ),
		],
	];
}


/**
 * Возвращает список выбранных популярных категорий для текущей страницы.
 *
 * @param int|null $post_id ID записи (по умолчанию текущая).
 *
 * @return WP_Term[] Список объектов терминов таксономии `product_cat`.
 */
function tb457_get_popular_categories( ?int $post_id = null ): array {
	if ( ! $post_id ) {
		$post_id = get_the_ID();
	}

	$items = tb457_get_post_meta( $post_id, 'popular_categories' );
	if ( empty( $items ) || ! is_array( $items ) ) {
		return [];
	}

	$terms = [];

	foreach ( $items as $item ) {
		if ( empty( $item['id'] ) ) {
			continue;
		}

		$term = get_term( (int) $item['id'], 'product_cat' );

		if ( $term instanceof WP_Term && ! is_wp_error( $term ) ) {
			$terms[] = $term;
		}
	}

	return $terms;
}


/**
 * Возвращает массив объектов WC_Product, выбранных в настройках главной страницы.
 *
 * @param int|null $post_id ID страницы, где заданы поля (по умолчанию текущая страница).
 *
 * @return WC_Product[] Массив товаров WooCommerce.
 */
function tb457_get_popular_products( ?int $post_id = null ): array {
	if ( ! $post_id ) {
		$post_id = get_the_ID();
	}

	$associations = tb457_get_post_meta( $post_id, 'popular_products' );

	if ( empty( $associations ) || ! is_array( $associations ) ) {
		return [];
	}

	$products = [];

	foreach ( $associations as $assoc ) {
		if ( isset( $assoc['id'] ) && $assoc['type'] === 'post' ) {
			$product = wc_get_product( (int) $assoc['id'] );
			if ( $product instanceof WC_Product ) {
				$products[] = $product;
			}
		}
	}

	return $products;
}

/**
 * Возвращает список FAQ из настроек главной страницы.
 *
 * @param int|null $post_id ID страницы, на которой указаны настройки.
 *
 * @return array<int, array{
 *     answer: string,
 *     question: string,
 * }>
 */
function tb457_get_faq_items( ?int $post_id = null ): array {
	if ( ! $post_id ) {
		$post_id = get_the_ID();
	}

	$faq_items = tb457_get_post_meta( $post_id, 'faq_items' );

	if ( ! is_array( $faq_items ) ) {
		return [];
	}

	return array_map( static function ( array $item ): array {
		return [
			'question' => $item['question'] ?? '',
			'answer'   => $item['answer'] ?? '',
		];
	}, $faq_items );
}

/**
 * Возвращает массив логотипов партнёров.
 *
 * @param int|null $post_id ID страницы (по умолчанию — текущая).
 *
 * @return array<int, array{logo_id:int, link:string|null, label:string}>
 */
function tb457_get_partners_gallery( ?int $post_id = null ): array {
	if ( ! $post_id ) {
		$post_id = get_the_ID();
	}

	$items = tb457_get_post_meta( $post_id, 'partners_gallery' );

	if ( empty( $items ) || ! is_array( $items ) ) {
		return [];
	}

	$result = [];

	foreach ( $items as $item ) {
		$logo_id = intval( $item['logo'] ?? 0 );
		if ( ! $logo_id ) {
			continue;
		}

		$result[] = [
			'logo_id' => $logo_id,
			'link'    => ! empty( $item['link'] ) ? $item['link'] : null,
			'label'   => ! empty( $item['label'] ) ? $item['label'] : '',
		];
	}

	return $result;
}
