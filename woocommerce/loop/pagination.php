<?php

$total   = $total ?? wc_get_loop_prop( 'total_pages' );
$current = $current ?? wc_get_loop_prop( 'current_page' );
$base    = $base ?? esc_url_raw( str_replace( 999999999,
	'%#%',
	remove_query_arg( 'add-to-cart', get_pagenum_link( 999999999, false ) ) ) );
$format  = $format ?? '';

if ( $total <= 1 ) {
	return;
}

$links = paginate_links( [
	'base'      => $base,
	'format'    => $format,
	'add_args'  => false,
	'current'   => max( 1, $current ),
	'total'     => $total,
	'prev_text' => '&laquo;',
	'next_text' => '&raquo;',
	'type'      => 'array',
	'end_size'  => 1,
	'mid_size'  => 2,
] );

if ( ! empty( $links ) ) :
	?>
    <nav aria-label="<?php esc_attr_e( 'Product Pagination', 'woocommerce' ); ?>">
        <ul class="pagination justify-content-center my-4">
			<?php foreach ( $links as $link ) : ?>
				<?php
				$link      = str_replace( 'page-numbers', 'page-link', $link );
				$is_active = str_contains( $link, 'current' );

				if ( $is_active ) {
					echo '<li class="page-item active" aria-current="page">' . $link . '</li>';
				} elseif ( str_contains( $link, 'dots' ) ) {
					echo '<li class="page-item disabled">' . $link . '</li>';
				} else {
					echo '<li class="page-item">' . $link . '</li>';
				}
				?>
			<?php endforeach; ?>
        </ul>
    </nav>
<?php endif; ?>
