<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'wp_ajax_nopriv_fc_submit', 'fc_handle_submit' );
add_action( 'wp_ajax_fc_submit', 'fc_handle_submit' );

function fc_form_schema( $type ) {
	// name => [label, required, kind]
	if ( 'register' === $type ) {
		return array(
			'judul'      => array( 'Judul Pelatihan', false, 'text' ),
			'jumlah'     => array( 'Jumlah Peserta', false, 'text' ),
			'perusahaan' => array( 'Nama Perusahaan', true, 'text' ),
			'nama'       => array( 'Nama Kontak (PIC)', true, 'text' ),
			'email'      => array( 'Email', true, 'email' ),
			'hp'         => array( 'No HP', true, 'text' ),
			'lokasi'     => array( 'Lokasi Pelaksanaan', false, 'text' ),
			'waktu'      => array( 'Perkiraan Waktu', false, 'text' ),
			'pesan'      => array( 'Catatan', false, 'textarea' ),
		);
	}
	return array(
		'nama'       => array( 'Nama Lengkap', true, 'text' ),
		'perusahaan' => array( 'Nama Perusahaan', true, 'text' ),
		'email'      => array( 'Email', true, 'email' ),
		'hp'         => array( 'No HP', true, 'text' ),
		'judul'      => array( 'Judul Pelatihan', true, 'text' ),
		'pesan'      => array( 'Pesan', true, 'textarea' ),
	);
}

function fc_handle_submit() {
	if ( ! check_ajax_referer( 'fc_form', 'nonce', false ) ) {
		wp_send_json_error( array( 'message' => __( 'Sesi kedaluwarsa. Muat ulang halaman lalu coba lagi.', 'fresh-consultant' ) ), 403 );
	}
	if ( ! empty( $_POST['website'] ) ) { // Honeypot: pretend success, store nothing.
		wp_send_json_success( array( 'message' => __( 'Terima kasih.', 'fresh-consultant' ) ) );
	}
	$ip  = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
	$key = 'fc_rl_' . md5( $ip );
	if ( get_transient( $key ) ) {
		wp_send_json_error( array( 'message' => __( 'Mohon tunggu beberapa detik sebelum mengirim lagi.', 'fresh-consultant' ) ), 429 );
	}
	$type   = ( isset( $_POST['form_type'] ) && 'register' === $_POST['form_type'] ) ? 'register' : 'contact';
	$data   = array();
	$data_raw = array();
	$errors = array();
	foreach ( fc_form_schema( $type ) as $name => $f ) {
		$raw = isset( $_POST[ $name ] ) ? wp_unslash( $_POST[ $name ] ) : '';
		$val = 'textarea' === $f[2] ? sanitize_textarea_field( $raw ) : sanitize_text_field( $raw );
		if ( $f[1] && '' === $val ) {
			$errors[ $name ] = __( 'Kolom ini wajib diisi.', 'fresh-consultant' );
		} elseif ( 'email' === $f[2] && '' !== $val && ! is_email( $val ) ) {
			$errors[ $name ] = __( 'Format email tidak valid.', 'fresh-consultant' );
		}
		$data[ $f[0] ] = $val;
		$data_raw[ $name ] = $val;
	}
	if ( $errors ) {
		wp_send_json_error( array( 'message' => __( 'Periksa kembali isian Anda.', 'fresh-consultant' ), 'errors' => $errors ), 422 );
	}
	$title = $data_raw['perusahaan'] . ( $data_raw['judul'] ? ' — ' . $data_raw['judul'] : '' );
	$id    = wp_insert_post( array( 'post_type' => 'pendaftaran', 'post_status' => 'publish', 'post_title' => $title ), true );
	if ( is_wp_error( $id ) || ! $id ) {
		wp_send_json_error( array( 'message' => __( 'Data gagal disimpan. Silakan coba lagi atau hubungi kami langsung.', 'fresh-consultant' ) ), 500 );
	}
	update_post_meta( $id, '_fc_data', $data );
	update_post_meta( $id, '_fc_type', 'register' === $type ? 'Pendaftaran Pelatihan' : 'Form Detail Pelatihan' );

	$to   = fc_opt( 'notify_email' ) ?: get_option( 'admin_email' );
	$body = '';
	foreach ( $data as $l => $v ) {
		$body .= $l . ': ' . $v . "\n";
	}
	$headers = array();
	if ( is_email( $data_raw['email'] ) ) {
		$headers[] = 'Reply-To: ' . $data_raw['nama'] . ' <' . $data_raw['email'] . '>';
	}
	$sent = wp_mail( $to, '[' . get_bloginfo( 'name' ) . '] Pendaftaran baru: ' . $title, $body, $headers );
	update_post_meta( $id, '_fc_mail_sent', $sent ? 1 : 0 );
	set_transient( $key, 1, 10 );

	// Data is safely stored, so success is truthful even if the notification mail failed (flagged in admin).
	wp_send_json_success( array( 'message' => __( 'Terima kasih! Pendaftaran Anda sudah kami terima. Tim kami akan segera menghubungi Anda.', 'fresh-consultant' ) ) );
}
