<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'init', function () {
	register_post_type( 'pelatihan', array(
		'labels'       => array( 'name' => __( 'Pelatihan', 'fresh-consultant' ), 'singular_name' => __( 'Pelatihan', 'fresh-consultant' ), 'add_new_item' => __( 'Tambah Pelatihan', 'fresh-consultant' ), 'edit_item' => __( 'Edit Pelatihan', 'fresh-consultant' ) ),
		'public'       => true,
		'has_archive'  => 'pelatihan',
		'rewrite'      => array( 'slug' => 'pelatihan' ),
		'menu_icon'    => 'dashicons-welcome-learn-more',
		'supports'     => array( 'title', 'editor', 'thumbnail', 'excerpt' ),
		'show_in_rest' => true,
	) );
	register_taxonomy( 'kategori_pelatihan', 'pelatihan', array(
		'labels'       => array( 'name' => __( 'Kategori Pelatihan', 'fresh-consultant' ), 'singular_name' => __( 'Kategori', 'fresh-consultant' ) ),
		'hierarchical' => true,
		'rewrite'      => array( 'slug' => 'kategori-pelatihan' ),
		'show_in_rest' => true,
		'show_admin_column' => true,
	) );
	register_post_type( 'pendaftaran', array(
		'labels'       => array( 'name' => __( 'Pendaftaran', 'fresh-consultant' ), 'singular_name' => __( 'Pendaftaran', 'fresh-consultant' ) ),
		'public'       => false,
		'show_ui'      => true,
		'menu_icon'    => 'dashicons-clipboard',
		'supports'     => array( 'title' ),
		'capabilities' => array( 'create_posts' => 'do_not_allow' ),
		'map_meta_cap' => true,
	) );
} );

function fc_training_fields() {
	return array(
		'metode'        => array( 'select', 'Metode', array( 'Online' => 'Online', 'Offline' => 'Tatap Muka (Offline)' ) ),
		'lokasi'        => array( 'text', 'Kota / Lokasi', 'mis. Yogyakarta' ),
		'tanggal_mulai' => array( 'date', 'Tanggal mulai (untuk pengurutan)', '' ),
		'tanggal_label' => array( 'text', 'Label tanggal tampil', 'mis. 2 - 4 September 2026' ),
		'sertifikasi'   => array( 'checkbox', 'Pelatihan bersertifikasi (tampil di blok "Sertifikasi")', '' ),
		'sert_note'     => array( 'text', 'Catatan sertifikat', 'mis. Termasuk Sertifikat Kompetensi KEMNAKER RI (Lulus Ujian Evaluasi)' ),
		'modul'         => array( 'textarea', 'Modul (baris "# Nama Kelompok" lalu satu modul per baris)', "# Kelompok Dasar\nNama modul (2JP)" ),
		'persyaratan'   => array( 'textarea', 'Persyaratan Peserta (satu per baris)', '' ),
		'fasilitas'     => array( 'textarea', 'Fasilitas (satu per baris)', '' ),
		'method'        => array( 'textarea', 'Training Method (satu per baris)', '' ),
		'jadwal'        => array( 'textarea', 'Jadwal (satu baris: Tanggal | Tempat | Kota)', '12 – 16 Agustus 2026 | - | Yogyakarta' ),
	);
}

add_action( 'add_meta_boxes', function () {
	add_meta_box( 'fc_training', __( 'Detail Pelatihan', 'fresh-consultant' ), function ( $post ) {
		wp_nonce_field( 'fc_training_save', 'fc_training_nonce' );
		echo '<table class="form-table">';
		foreach ( fc_training_fields() as $k => $f ) {
			$v = get_post_meta( $post->ID, '_fc_' . $k, true );
			echo '<tr><th><label for="fc_' . esc_attr( $k ) . '">' . esc_html( $f[1] ) . '</label></th><td>';
			switch ( $f[0] ) {
				case 'select':
					echo '<select id="fc_' . esc_attr( $k ) . '" name="fc_' . esc_attr( $k ) . '">';
					foreach ( $f[2] as $val => $lab ) {
						echo '<option value="' . esc_attr( $val ) . '"' . selected( $v, $val, false ) . '>' . esc_html( $lab ) . '</option>';
					}
					echo '</select>';
					break;
				case 'checkbox':
					echo '<input type="checkbox" id="fc_' . esc_attr( $k ) . '" name="fc_' . esc_attr( $k ) . '" value="1"' . checked( $v, '1', false ) . '>';
					break;
				case 'textarea':
					echo '<textarea class="large-text" rows="6" id="fc_' . esc_attr( $k ) . '" name="fc_' . esc_attr( $k ) . '" placeholder="' . esc_attr( $f[2] ) . '">' . esc_textarea( $v ) . '</textarea>';
					break;
				default:
					echo '<input class="regular-text" type="' . esc_attr( $f[0] ) . '" id="fc_' . esc_attr( $k ) . '" name="fc_' . esc_attr( $k ) . '" value="' . esc_attr( $v ) . '" placeholder="' . esc_attr( $f[2] ) . '">';
			}
			echo '</td></tr>';
		}
		echo '</table>';
	}, 'pelatihan', 'normal', 'high' );

	add_meta_box( 'fc_reg_data', __( 'Data Pendaftar', 'fresh-consultant' ), function ( $post ) {
		$data = get_post_meta( $post->ID, '_fc_data', true );
		echo '<table class="widefat striped">';
		foreach ( (array) $data as $k => $v ) {
			echo '<tr><th style="width:200px">' . esc_html( $k ) . '</th><td>' . nl2br( esc_html( $v ) ) . '</td></tr>';
		}
		echo '</table><p>' . esc_html( get_post_meta( $post->ID, '_fc_mail_sent', true ) ? 'Notifikasi email terkirim.' : 'Notifikasi email GAGAL terkirim (data tetap tersimpan).' ) . '</p>';
	}, 'pendaftaran', 'normal', 'high' );
} );

add_action( 'save_post_pelatihan', function ( $post_id ) {
	if ( ! isset( $_POST['fc_training_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['fc_training_nonce'] ) ), 'fc_training_save' ) ) {
		return;
	}
	if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	foreach ( fc_training_fields() as $k => $f ) {
		$raw = isset( $_POST[ 'fc_' . $k ] ) ? wp_unslash( $_POST[ 'fc_' . $k ] ) : '';
		$val = 'textarea' === $f[0] ? sanitize_textarea_field( $raw ) : sanitize_text_field( $raw );
		if ( 'checkbox' === $f[0] ) {
			$val = $raw ? '1' : '0';
		}
		update_post_meta( $post_id, '_fc_' . $k, $val );
	}
} );

add_filter( 'manage_pendaftaran_posts_columns', function () {
	return array( 'cb' => '<input type="checkbox">', 'title' => 'Pendaftaran', 'fc_type' => 'Jenis', 'fc_mail' => 'Email', 'date' => 'Tanggal' );
} );
add_action( 'manage_pendaftaran_posts_custom_column', function ( $col, $id ) {
	if ( 'fc_type' === $col ) {
		echo esc_html( get_post_meta( $id, '_fc_type', true ) );
	} elseif ( 'fc_mail' === $col ) {
		echo get_post_meta( $id, '_fc_mail_sent', true ) ? '✓' : '✗';
	}
}, 10, 2 );

add_action( 'init', function () {
	if ( get_option( 'fc_rewrite_version' ) !== FC_VERSION ) {
		flush_rewrite_rules( false );
		update_option( 'fc_rewrite_version', FC_VERSION );
	}
}, 99 );
