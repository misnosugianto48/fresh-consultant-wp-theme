<?php
/**
 * Template Name: Pendaftaran Pelatihan
 */
get_header();
$img   = fc_img_url( 'register_image', 'large' );
$judul = fc_get( 'judul' );
?>
<div class="fc-container fc-main">
	<div class="fc-reg">
		<div class="fc-reg__side">
			<h1><?php esc_html_e( 'Pendaftaran Pelatihan', 'fresh-consultant' ); ?></h1>
			<p><?php esc_html_e( 'Lengkapi data secara bertahap', 'fresh-consultant' ); ?></p>
			<?php if ( $img ) : ?><img src="<?php echo esc_url( $img ); ?>" alt="" loading="lazy"><?php endif; ?>
		</div>
		<div class="fc-reg__main">
			<form data-fc-form data-steps="3" novalidate>
				<input type="hidden" name="action" value="fc_submit"><input type="hidden" name="form_type" value="register">
				<div class="fc-hp" aria-hidden="true"><label>Website <input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>
				<h2><?php esc_html_e( 'Daftarkan kebutuhan pelatihan Anda', 'fresh-consultant' ); ?></h2>
				<div class="fc-progress" aria-hidden="true"><span></span><span></span><span></span></div>
				<div class="fc-progress__meta"><span data-step-label>Langkah 1 dari 3</span><span data-step-name>Kebutuhan Pelatihan</span></div>

				<fieldset class="fc-step is-active" data-step="1" data-name="Kebutuhan Pelatihan" style="border:0;padding:0;margin:0">
					<legend class="fc-step__title" style="width:100%"><?php esc_html_e( 'Informasi Pelatihan', 'fresh-consultant' ); ?></legend>
					<div class="fc-grid2">
						<?php
						fc_form_field( 'judul', 'Judul Pelatihan', array( 'ph' => 'Masukkan judul pelatihan', 'value' => $judul ) );
						fc_form_field( 'jumlah', 'Jumlah Peserta', array( 'ph' => 'Contoh : 10 Peserta' ) );
						?>
					</div>
					<?php fc_form_field( 'perusahaan', 'Nama Perusahaan', array( 'req' => true, 'ph' => 'Masukkan nama perusahaan', 'autocomplete' => 'organization' ) ); ?>
				</fieldset>

				<fieldset class="fc-step" data-step="2" data-name="Kontak Anda" style="border:0;padding:0;margin:0">
					<legend class="fc-step__title" style="width:100%"><?php esc_html_e( 'Informasi Kontak', 'fresh-consultant' ); ?></legend>
					<?php fc_form_field( 'nama', 'Nama Kontak (PIC)', array( 'req' => true, 'ph' => 'Masukkan nama lengkap Anda', 'autocomplete' => 'name' ) ); ?>
					<div class="fc-grid2">
						<?php
						fc_form_field( 'email', 'Email', array( 'req' => true, 'type' => 'email', 'ph' => 'Masukkan email Anda', 'autocomplete' => 'email' ) );
						fc_form_field( 'hp', 'No Hp', array( 'req' => true, 'type' => 'tel', 'ph' => 'Masukkan nomor HP Anda', 'autocomplete' => 'tel' ) );
						?>
					</div>
				</fieldset>

				<fieldset class="fc-step" data-step="3" data-name="Rencana Pelaksanaan" style="border:0;padding:0;margin:0">
					<legend class="fc-step__title" style="width:100%"><?php esc_html_e( 'Rencana Pelaksanaan', 'fresh-consultant' ); ?></legend>
					<div class="fc-grid2">
						<?php
						fc_form_field( 'lokasi', 'Lokasi Pelaksanaan', array( 'ph' => 'Contoh : Yogyakarta' ) );
						fc_form_field( 'waktu', 'Perkiraan Waktu', array( 'ph' => 'Contoh : Oktober 2026' ) );
						fc_form_field( 'pesan', 'Catatan', array( 'type' => 'textarea', 'ph' => 'Tulis kebutuhan tambahan Anda' ) );
						?>
					</div>
				</fieldset>

				<div class="fc-status" role="status" aria-live="polite"></div>
				<div class="fc-actions">
					<button type="button" class="fc-btn fc-btn--ghost" data-prev hidden><?php echo fc_icon( 'chevron-left' ); // phpcs:ignore ?> <?php esc_html_e( 'Kembali', 'fresh-consultant' ); ?></button>
					<button type="button" class="fc-btn" data-next><?php esc_html_e( 'Selanjutnya', 'fresh-consultant' ); ?> <?php echo fc_icon( 'chevron-right' ); // phpcs:ignore ?></button>
					<button type="submit" class="fc-btn" data-submit hidden><span class="fc-spin"></span><span class="fc-btn__t"><?php esc_html_e( 'Kirim Pendaftaran', 'fresh-consultant' ); ?></span></button>
				</div>
			</form>
		</div>
	</div>
</div>
<?php get_footer(); ?>
