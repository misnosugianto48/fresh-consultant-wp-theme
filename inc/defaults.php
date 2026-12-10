<?php
/**
 * Default pages and real, editable menus ("Menu Utama Bawaan", "Menu Footer Bawaan").
 * Created once automatically; can be restored from Appearance > Pulihkan Menu Bawaan.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function fc_default_page( $slug, $title, $template = '', $content = '' ) {
	$p = get_page_by_path( $slug );
	if ( $p ) {
		$id = (int) $p->ID;
		if ( $template ) {
			update_post_meta( $id, '_wp_page_template', $template );
		}
		return $id;
	}
	$id = wp_insert_post( array( 'post_type' => 'page', 'post_status' => 'publish', 'post_title' => $title, 'post_name' => $slug, 'post_content' => $content ) );
	if ( $id && ! is_wp_error( $id ) && $template ) {
		update_post_meta( $id, '_wp_page_template', $template );
	}
	return is_wp_error( $id ) ? 0 : (int) $id;
}

function fc_default_content( $slug ) {
	switch ( $slug ) {
		case 'tentang-kami':
			return '<p class="fc-prose">PT Fresh Galang Mandiri adalah lembaga pelatihan dan konsultasi yang berfokus pada pengembangan kompetensi kemampuan manusia dan keselamatan kerja.</p><p class="fc-prose">Kami hadir untuk membantu individu dan perusahaan siap menghadapi tantangan profesional melalui program pelatihan terstruktur, bermutu, dan bersertifikasi.</p>';
		case 'artikel':
			return '<p class="fc-prose">Halaman artikel akan diisi dengan informasi terbaru, tips, dan berputar seputar dunia pelatihan serta sertifikasi kompetensi.</p><p class="fc-prose">Tunggu update menarik dari kami.</p>';
		case 'aktivitas':
			return '<p class="fc-prose">Kegiatan dan acara pelatihan yang telah kami adakan akan ditampilkan di halaman ini.</p><p class="fc-prose">Lihat jejak pelatihan kami bersama mitra dan peserta di berbagai kota.</p>';
		case 'kontak':
			return '<p class="fc-prose">Butuh konsultasi atau informasi lebih lanjut tentang program pelatihan kami?</p><p class="fc-prose">Hubungi kami melalui kontak di bawah atau isi formulir di halaman ini.</p>';
		default:
			return '';
	}
}

function fc_build_default_menus( $assign_force = false ) {
	$pages = array(
		'tentang-kami' => fc_default_page( 'tentang-kami', 'Tentang Kami', '', fc_default_content( 'tentang-kami' ) ),
		'artikel'      => fc_default_page( 'artikel', 'Artikel', '', fc_default_content( 'artikel' ) ),
		'aktivitas'    => fc_default_page( 'aktivitas', 'Aktivitas', '', fc_default_content( 'aktivitas' ) ),
		'kontak'       => fc_default_page( 'kontak', 'Kontak', '', fc_default_content( 'kontak' ) ),
		'pendaftaran'  => fc_default_page( 'pendaftaran-pelatihan', 'Pendaftaran Pelatihan', 'page-templates/pendaftaran.php', '' ),
	);
	$arch = get_post_type_archive_link( 'pelatihan' ) ?: home_url( '/pelatihan/' );
	$add_link = function ( $menu, $title, $url, $parent = 0 ) {
		return wp_update_nav_menu_item( $menu, 0, array( 'menu-item-title' => $title, 'menu-item-url' => $url, 'menu-item-status' => 'publish', 'menu-item-type' => 'custom', 'menu-item-parent-id' => $parent ) );
	};
	$add_page = function ( $menu, $page_id ) {
		if ( $page_id ) {
			wp_update_nav_menu_item( $menu, 0, array( 'menu-item-object-id' => $page_id, 'menu-item-object' => 'page', 'menu-item-type' => 'post_type', 'menu-item-status' => 'publish' ) );
		}
	};
	$make = function ( $name ) {
		$old = wp_get_nav_menu_object( $name );
		if ( $old ) {
			wp_delete_nav_menu( $old->term_id );
		}
		return wp_create_nav_menu( $name );
	};

	$main = $make( 'Menu Utama Bawaan' );
	if ( ! is_wp_error( $main ) ) {
		$add_link( $main, 'Beranda', home_url( '/' ) );
		$add_page( $main, $pages['tentang-kami'] );
		$pel = $add_link( $main, 'Pelatihan', $arch );
		if ( ! is_wp_error( $pel ) ) {
			$add_link( $main, 'Sertifikasi', $arch . '#sertifikasi', $pel );
			$add_link( $main, 'Non Sertifikasi', $arch . '#non-sertifikasi', $pel );
		}
		$add_page( $main, $pages['artikel'] );
		$add_page( $main, $pages['aktivitas'] );
		$add_page( $main, $pages['kontak'] );
	}
	$foot = $make( 'Menu Footer Bawaan' );
	if ( ! is_wp_error( $foot ) ) {
		$add_link( $foot, 'Beranda', home_url( '/' ) );
		$add_page( $foot, $pages['tentang-kami'] );
		$add_page( $foot, $pages['kontak'] );
		$add_page( $foot, $pages['artikel'] );
		$add_page( $foot, $pages['aktivitas'] );
	}

	$loc = get_nav_menu_locations();
	if ( ! is_wp_error( $main ) && ( $assign_force || empty( $loc['primary'] ) ) ) {
		$loc['primary'] = $main;
	}
	if ( ! is_wp_error( $foot ) && ( $assign_force || empty( $loc['footer'] ) ) ) {
		$loc['footer'] = $foot;
	}
	set_theme_mod( 'nav_menu_locations', $loc );
}

add_action( 'admin_init', function () {
	if ( current_user_can( 'edit_theme_options' ) && ! get_option( 'fc_defaults_done' ) ) {
		fc_build_default_menus( false );
		update_option( 'fc_defaults_done', 1 );
	}
} );

add_action( 'admin_menu', function () {
	add_theme_page( __( 'Pulihkan Menu Bawaan', 'fresh-consultant' ), __( 'Pulihkan Menu Bawaan', 'fresh-consultant' ), 'edit_theme_options', 'fc-restore-menus', function () {
		if ( isset( $_POST['fc_restore'] ) && check_admin_referer( 'fc_restore_menus' ) && current_user_can( 'edit_theme_options' ) ) {
			fc_build_default_menus( isset( $_POST['fc_assign'] ) );
			echo '<div class="notice notice-success"><p>' . esc_html__( 'Menu bawaan dipulihkan. Lihat di Appearance → Menus.', 'fresh-consultant' ) . '</p></div>';
		}
		echo '<div class="wrap"><h1>' . esc_html__( 'Pulihkan Menu Bawaan', 'fresh-consultant' ) . '</h1>';
		echo '<p>' . esc_html__( 'Membuat ulang "Menu Utama Bawaan" dan "Menu Footer Bawaan" (menu yang sudah ada dengan nama sama akan diganti). Menu buatan Anda sendiri tidak disentuh.', 'fresh-consultant' ) . '</p>';
		echo '<form method="post">';
		wp_nonce_field( 'fc_restore_menus' );
		echo '<p><label><input type="checkbox" name="fc_assign" value="1"> ' . esc_html__( 'Pasang kembali ke lokasi Menu Utama & Footer', 'fresh-consultant' ) . '</label></p>';
		echo '<p><button class="button button-primary" name="fc_restore" value="1">' . esc_html__( 'Pulihkan', 'fresh-consultant' ) . '</button></p></form></div>';
	} );
} );
