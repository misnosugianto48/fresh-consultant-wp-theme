<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'after_setup_theme', function () {
	load_theme_textdomain( 'fresh-consultant', get_template_directory() . '/languages' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'comment-list', 'comment-form', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'custom-logo', array( 'height' => 120, 'width' => 320, 'flex-height' => true, 'flex-width' => true ) );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'align-wide' );
	add_image_size( 'fc-card', 240, 240, true );
	add_image_size( 'fc-hero', 960, 720, true );
	register_nav_menus( array(
		'primary' => __( 'Menu Utama', 'fresh-consultant' ),
		'footer'  => __( 'Menu Footer (Navigasi)', 'fresh-consultant' ),
	) );
} );

/* Dropdown toggle button for items with children. */
add_filter( 'walker_nav_menu_start_el', function ( $output, $item, $depth, $args ) {
	if ( 'primary' === ( $args->theme_location ?? '' ) && 0 === $depth && in_array( 'menu-item-has-children', (array) $item->classes, true ) ) {
		$output .= '<button type="button" class="fc-sub-toggle" aria-expanded="false" aria-label="' . esc_attr__( 'Buka submenu', 'fresh-consultant' ) . '">' . fc_icon( 'chevron-down' ) . '</button>';
	}
	return $output;
}, 10, 4 );

/* Customizer: all editable business content. */
function fc_customizer_fields() {
	return array(
		'company_name'   => array( 'text', 'Nama Perusahaan', 'PT FRESH GALANG MANDIRI' ),
		'address'        => array( 'textarea', 'Alamat', 'No. 41/B1, Perum Nitikan Jaya Residence Jl. Nitikan Baru, Sorosutan, Kec. Umbulharjo, Kota Yogyakarta, Daerah Istimewa Yogyakarta 55162' ),
		'phone'          => array( 'text', 'Telepon', '(0274) 422-1986' ),
		'email'          => array( 'text', 'Email', 'fresh_consultant@yahoo.com' ),
		'notify_email'   => array( 'text', 'Email penerima pendaftaran (kosong = email admin)', '' ),
		'contact_url'    => array( 'url', 'URL tombol "Hubungi Kami"', '' ),
		'logo_light'     => array( 'image', 'Logo versi terang (opsional, untuk header transparan & footer)', '' ),
		'hero_image'     => array( 'image', 'Gambar hero halaman Daftar Pelatihan', '' ),
		'register_image' => array( 'image', 'Foto panel halaman Pendaftaran Pelatihan', '' ),
		'badge_alpk3'    => array( 'image', 'Badge ALPK3 Indonesia (Terdaftar di)', '' ),
		'badge_iso1'     => array( 'image', 'Badge ISO 9001:2015', '' ),
		'badge_iso2'     => array( 'image', 'Badge ISO 45001:2018', '' ),
		'social_linkedin'  => array( 'url', 'LinkedIn', '' ),
		'social_instagram' => array( 'url', 'Instagram', '' ),
		'social_facebook'  => array( 'url', 'Facebook', '' ),
		'social_youtube'   => array( 'url', 'YouTube', '' ),
		'social_tiktok'    => array( 'url', 'TikTok', '' ),
	);
}

add_action( 'customize_register', function ( WP_Customize_Manager $wp ) {
	$wp->add_section( 'fc_company', array( 'title' => __( 'Fresh Consultant: Konten', 'fresh-consultant' ), 'priority' => 30 ) );
	foreach ( fc_customizer_fields() as $key => $f ) {
		$sanitize = array( 'text' => 'sanitize_text_field', 'textarea' => 'sanitize_textarea_field', 'url' => 'esc_url_raw', 'image' => 'absint' );
		$wp->add_setting( 'fc_' . $key, array( 'default' => $f[2], 'sanitize_callback' => $sanitize[ $f[0] ] ) );
		if ( 'image' === $f[0] ) {
			$wp->add_control( new WP_Customize_Media_Control( $wp, 'fc_' . $key, array( 'label' => $f[1], 'section' => 'fc_company', 'mime_type' => 'image' ) ) );
		} else {
			$wp->add_control( 'fc_' . $key, array( 'label' => $f[1], 'section' => 'fc_company', 'type' => $f[0] ) );
		}
	}
} );

/* Archive main query is replaced by custom section queries. */
add_action( 'pre_get_posts', function ( $q ) {
	if ( ! is_admin() && $q->is_main_query() && $q->is_post_type_archive( 'pelatihan' ) ) {
		$q->set( 'posts_per_page', 1 );
		$q->set( 'no_found_rows', true );
	}
} );

add_filter( 'body_class', function ( $c ) {
	if ( is_post_type_archive( 'pelatihan' ) ) {
		$c[] = 'has-overlay-header';
	}
	return $c;
} );
