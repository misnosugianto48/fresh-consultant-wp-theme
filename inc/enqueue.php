<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'wp_enqueue_scripts', function () {
	wp_enqueue_style( 'fc-fonts', 'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap', array(), null );
	wp_enqueue_style( 'fresh-consultant', get_stylesheet_uri(), array( 'fc-fonts' ), FC_VERSION );
	wp_enqueue_script( 'fresh-consultant', get_template_directory_uri() . '/assets/js/main.js', array(), FC_VERSION, array( 'in_footer' => true, 'strategy' => 'defer' ) );
	wp_localize_script( 'fresh-consultant', 'FC', array(
		'ajaxUrl' => admin_url( 'admin-ajax.php' ),
		'nonce'   => wp_create_nonce( 'fc_form' ),
		'i18n'    => array(
			'required' => __( 'Kolom ini wajib diisi.', 'fresh-consultant' ),
			'email'    => __( 'Format email tidak valid.', 'fresh-consultant' ),
			'failed'   => __( 'Tidak dapat terhubung ke server. Silakan coba lagi.', 'fresh-consultant' ),
		),
	) );
} );

add_filter( 'wp_resource_hints', function ( $urls, $type ) {
	if ( 'preconnect' === $type ) {
		$urls[] = 'https://fonts.googleapis.com';
		$urls[] = array( 'href' => 'https://fonts.gstatic.com', 'crossorigin' );
	}
	return $urls;
}, 10, 2 );
