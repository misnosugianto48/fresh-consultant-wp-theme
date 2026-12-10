<?php
get_header();
while ( have_posts() ) : the_post();
	$id    = get_the_ID();
	$modul = fc_lines( fc_meta( $id, 'modul' ) );
	$groups = array(); $cur = null;
	foreach ( $modul as $line ) {
		if ( 0 === strpos( $line, '#' ) ) { $cur = trim( ltrim( $line, '# ' ) ); $groups[ $cur ] = array(); }
		else { if ( null === $cur ) { $cur = 'Modul'; $groups[ $cur ] = array(); } $groups[ $cur ][] = $line; }
	}
	$tabs = array();
	$lists = array( 'persyaratan' => 'Persyaratan Peserta', 'fasilitas' => 'Fasilitas', 'method' => 'Training Method' );
	$jadwal = fc_lines( fc_meta( $id, 'jadwal' ) );
	$tabs['overview'] = 'Overview';
	if ( $groups ) { $tabs['kurikulum'] = 'Kurikulum'; }
	if ( fc_lines( fc_meta( $id, 'persyaratan' ) ) ) { $tabs['persyaratan'] = 'Persyaratan'; }
	if ( fc_lines( fc_meta( $id, 'fasilitas' ) ) ) { $tabs['fasilitas'] = 'Fasilitas'; }
	if ( fc_lines( fc_meta( $id, 'method' ) ) ) { $tabs['method'] = 'Training Method'; }
	if ( $jadwal ) { $tabs['jadwal'] = 'Jadwal'; }
	$check = function ( $items ) { echo '<ul class="fc-checks">'; foreach ( $items as $i ) { echo '<li>' . fc_icon( 'check' ) . '<span>' . esc_html( $i ) . '</span></li>'; } echo '</ul>'; }; // phpcs:ignore
	?>
	<section class="fc-th-hero">
		<div class="fc-container fc-th-hero__in">
			<div>
				<h1><?php the_title(); ?></h1>
				<?php if ( fc_meta( $id, 'sert_note' ) ) : ?><p class="fc-note"><?php echo fc_icon( 'check' ); // phpcs:ignore ?> <?php echo esc_html( fc_meta( $id, 'sert_note' ) ); ?></p><?php endif; ?>
				<a class="fc-btn" href="#daftar"><?php esc_html_e( 'Daftar Pelatihan Sekarang', 'fresh-consultant' ); ?></a>
			</div>
			<div class="fc-th-hero__img"><?php echo has_post_thumbnail() ? get_the_post_thumbnail( $id, 'fc-hero', array( 'fetchpriority' => 'high', 'alt' => esc_attr( get_the_title() ) ) ) : fc_thumb( $id ); // phpcs:ignore ?></div>
		</div>
	</section>
	<div class="fc-infobar"><div class="fc-container fc-infobar__in">
		<?php if ( fc_date_label( $id ) ) : ?><div><?php echo fc_icon( 'calendar' ); // phpcs:ignore ?><span><?php echo esc_html( fc_date_label( $id ) ); ?></span></div><?php endif; ?>
		<div><?php echo fc_icon( 'book' ); // phpcs:ignore ?><span><?php echo esc_html( fc_method_label( $id ) ); ?></span></div>
		<?php if ( fc_meta( $id, 'lokasi' ) ) : ?><div><?php echo fc_icon( 'pin' ); // phpcs:ignore ?><span><?php echo esc_html( fc_meta( $id, 'lokasi' ) ); ?></span></div><?php endif; ?>
	</div></div>
	<nav class="fc-tabs" aria-label="<?php esc_attr_e( 'Bagian halaman', 'fresh-consultant' ); ?>"><div class="fc-container fc-tabs__in">
		<?php foreach ( $tabs as $k => $l ) : ?><a href="#<?php echo esc_attr( $k ); ?>"><?php echo esc_html( $l ); ?></a><?php endforeach; ?>
	</div></nav>

	<div class="fc-container fc-th-body">
		<div>
			<section class="fc-sec fc-reveal" id="overview">
				<h2><?php esc_html_e( 'Tentang Pelatihan', 'fresh-consultant' ); ?></h2>
				<div class="fc-prose"><?php the_content(); ?></div>
			</section>
			<?php if ( $groups ) : ?>
			<section class="fc-sec fc-reveal" id="kurikulum">
				<h2><?php esc_html_e( 'Modul yang Dipelajari', 'fresh-consultant' ); ?></h2>
				<?php foreach ( $groups as $name => $items ) : ?>
					<details class="fc-acc" open><summary><?php echo esc_html( $name ); ?><?php echo fc_icon( 'chevron-up' ); // phpcs:ignore ?></summary><?php $check( $items ); ?></details>
				<?php endforeach; ?>
			</section>
			<?php endif; ?>
			<?php foreach ( $lists as $k => $title ) : $items = fc_lines( fc_meta( $id, $k ) ); if ( ! $items ) { continue; } ?>
			<section class="fc-sec fc-reveal" id="<?php echo esc_attr( $k ); ?>">
				<h2><?php echo esc_html( $title ); ?></h2>
				<div class="fc-panel"><?php $check( $items ); ?></div>
			</section>
			<?php endforeach; ?>
			<?php if ( $jadwal ) : ?>
			<section class="fc-sec fc-reveal" id="jadwal">
				<h2><?php esc_html_e( 'Jadwal Pelatihan Tersedia', 'fresh-consultant' ); ?></h2>
				<div class="fc-table-wrap"><table class="fc-table"><thead><tr><th>Tanggal</th><th>Tempat</th><th>Kota</th></tr></thead><tbody>
					<?php foreach ( $jadwal as $row ) : $c = array_pad( array_map( 'trim', explode( '|', $row ) ), 3, '' ); ?>
						<tr><td><?php echo esc_html( $c[0] ); ?></td><td><?php echo esc_html( $c[1] ); ?></td><td><?php echo esc_html( $c[2] ); ?></td></tr>
					<?php endforeach; ?>
				</tbody></table></div>
			</section>
			<?php endif; ?>
		</div>
		<?php do_action( 'fc_before_registration_form', $id ); ?>
		<aside class="fc-side" id="daftar" aria-label="<?php esc_attr_e( 'Formulir pendaftaran', 'fresh-consultant' ); ?>">
			<form class="fc-formcard" data-fc-form novalidate>
				<input type="hidden" name="action" value="fc_submit"><input type="hidden" name="form_type" value="contact">
				<div class="fc-hp" aria-hidden="true"><label>Website <input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>
				<?php
				fc_form_field( 'nama', 'Nama Lengkap', array( 'req' => true, 'ph' => 'Masukkan nama lengkap Anda', 'autocomplete' => 'name' ) );
				fc_form_field( 'perusahaan', 'Nama Perusahaan', array( 'req' => true, 'ph' => 'Masukkan nama perusahaan', 'autocomplete' => 'organization' ) );
				fc_form_field( 'email', 'Email', array( 'req' => true, 'type' => 'email', 'ph' => 'Masukkan email Anda', 'autocomplete' => 'email' ) );
				fc_form_field( 'hp', 'No Hp', array( 'req' => true, 'type' => 'tel', 'ph' => 'Masukkan nomor HP Anda', 'autocomplete' => 'tel' ) );
				fc_form_field( 'judul', 'Judul Pelatihan', array( 'req' => true, 'ph' => 'Masukkan judul pelatihan', 'value' => get_the_title() ) );
				fc_form_field( 'pesan', 'Pesan', array( 'req' => true, 'type' => 'textarea', 'ph' => 'Tulis pesan Anda' ) );
				?>
				<button class="fc-btn fc-btn--block" type="submit"><span class="fc-spin"></span><span class="fc-btn__t"><?php esc_html_e( 'Daftar Pelatihan Sekarang', 'fresh-consultant' ); ?></span></button>
				<div class="fc-status" role="status" aria-live="polite"></div>
			</form>
		</aside>
		<?php do_action( 'fc_after_registration_form', $id ); ?>
	</div>

	<?php
	$rel = new WP_Query( array( 'post_type' => 'pelatihan', 'posts_per_page' => 3, 'post__not_in' => array( $id ), 'no_found_rows' => true,
		'tax_query' => has_term( '', 'kategori_pelatihan', $id ) ? array( array( 'taxonomy' => 'kategori_pelatihan', 'field' => 'term_id', 'terms' => wp_get_post_terms( $id, 'kategori_pelatihan', array( 'fields' => 'ids' ) ) ) ) : array() ) ); // phpcs:ignore WordPress.DB.SlowDBQuery
	<?php do_action( 'fc_before_related', $id ); ?>
	if ( $rel->have_posts() ) : ?>
	<section class="fc-related"><div class="fc-container">
		<h2><?php esc_html_e( 'Pelatihan yang Mungkin Anda Butuhkan', 'fresh-consultant' ); ?></h2>
		<div class="fc-cards"><?php while ( $rel->have_posts() ) : $rel->the_post(); fc_card(); endwhile; wp_reset_postdata(); ?></div>
	</div></section>
	<?php endif;
	<?php do_action( 'fc_after_related', $id ); ?>
endwhile;
get_footer();
