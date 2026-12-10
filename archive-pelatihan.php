<?php
get_header();
$hero  = fc_img_url( 'hero_image', 'full' );
$sert  = fc_get( 'sert' );
$cats  = get_terms( array( 'taxonomy' => 'kategori_pelatihan', 'hide_empty' => true ) );
$sel   = function ( $name, $val ) { return selected( fc_get( $name ), $val, false ); };
$blocks = array();
if ( 'non' !== $sert ) {
	$blocks[] = array( 'id' => 'sertifikasi', 'title' => __( 'Sertifikasi', 'fresh-consultant' ), 'cert' => true, 'param' => 'pg_sert', 'class' => '' );
}
if ( 'ya' !== $sert ) {
	$blocks[] = array( 'id' => 'non-sertifikasi', 'title' => __( 'Non Sertifikasi', 'fresh-consultant' ), 'cert' => false, 'param' => 'pg_non', 'class' => ' fc-block--tint' );
}
?>
<section class="fc-hero"<?php echo $hero ? ' style="background-image:url(' . esc_url( $hero ) . ')"' : ''; ?>>
	<div class="fc-container fc-hero__in">
		<p class="fc-hero__eyebrow"><?php esc_html_e( 'Program Pelatihan', 'fresh-consultant' ); ?></p>
		<h1><?php esc_html_e( 'Kembangkan Kompetensi, Siapkan Diri untuk Tantangan Profesional', 'fresh-consultant' ); ?></h1>
	</div>
</section>

<form class="fc-container fc-filter" method="get" action="<?php echo esc_url( get_post_type_archive_link( 'pelatihan' ) ); ?>" role="search" aria-label="<?php esc_attr_e( 'Cari dan filter pelatihan', 'fresh-consultant' ); ?>">
	<div class="fc-searchbar">
		<div class="fc-searchbar__field">
			<?php echo fc_icon( 'search' ); // phpcs:ignore ?>
			<label class="screen-reader-text" for="s_q"><?php esc_html_e( 'Cari pelatihan', 'fresh-consultant' ); ?></label>
			<input class="fc-input" id="s_q" type="search" name="s_q" value="<?php echo esc_attr( fc_get( 's_q' ) ); ?>" placeholder="<?php esc_attr_e( 'Cari pelatihan atau kompetensi...', 'fresh-consultant' ); ?>">
		</div>
		<button class="fc-btn" type="submit"><?php esc_html_e( 'Cari Pelatihan', 'fresh-consultant' ); ?></button>
	</div>
	<div class="fc-chips">
		<select name="kategori" aria-label="Kategori" data-autosubmit>
			<option value="">Kategori</option>
			<?php if ( $cats && ! is_wp_error( $cats ) ) : foreach ( $cats as $c ) : ?>
				<option value="<?php echo esc_attr( $c->slug ); ?>" <?php echo $sel( 'kategori', $c->slug ); // phpcs:ignore ?>><?php echo esc_html( $c->name ); ?></option>
			<?php endforeach; endif; ?>
		</select>
		<select name="metode" aria-label="Metode" data-autosubmit>
			<option value="">Metode</option>
			<option value="Online" <?php echo $sel( 'metode', 'Online' ); // phpcs:ignore ?>>Online</option>
			<option value="Offline" <?php echo $sel( 'metode', 'Offline' ); // phpcs:ignore ?>>Tatap Muka (Offline)</option>
		</select>
		<select name="sert" aria-label="Sertifikasi" data-autosubmit>
			<option value="">Sertifikasi</option>
			<option value="ya" <?php echo $sel( 'sert', 'ya' ); // phpcs:ignore ?>>Sertifikasi</option>
			<option value="non" <?php echo $sel( 'sert', 'non' ); // phpcs:ignore ?>>Non Sertifikasi</option>
		</select>
		<select name="lokasi" aria-label="Lokasi" data-autosubmit>
			<option value="">Lokasi</option>
			<?php foreach ( fc_locations() as $l ) : ?>
				<option value="<?php echo esc_attr( $l ); ?>" <?php echo $sel( 'lokasi', $l ); // phpcs:ignore ?>><?php echo esc_html( $l ); ?></option>
			<?php endforeach; ?>
		</select>
		<select name="urut" aria-label="Urutkan" data-autosubmit>
			<option value="">Urutkan</option>
			<option value="terbaru" <?php echo $sel( 'urut', 'terbaru' ); // phpcs:ignore ?>>Terbaru</option>
			<option value="tanggal" <?php echo $sel( 'urut', 'tanggal' ); // phpcs:ignore ?>>Tanggal Pelaksanaan</option>
			<option value="judul" <?php echo $sel( 'urut', 'judul' ); // phpcs:ignore ?>>Judul (A–Z)</option>
		</select>
		<noscript><button class="fc-btn fc-btn--ghost" type="submit">Terapkan</button></noscript>
	</div>
</form>

<?php do_action( 'fc_before_archive_blocks' ); ?>
<?php foreach ( $blocks as $b ) :
	$q = fc_training_query( $b['cert'], (int) fc_get( $b['param'] ) ?: 1 );
	?>
	<section class="fc-block<?php echo esc_attr( $b['class'] ); ?>" id="<?php echo esc_attr( $b['id'] ); ?>" style="scroll-margin-top:20px">
		<div class="fc-container">
			<h2 class="fc-reveal"><?php echo esc_html( $b['title'] ); ?></h2>
			<?php if ( $q->have_posts() ) : ?>
				<?php do_action( 'fc_before_cards', $b['id'], $b['cert'] ); ?>
				<div class="fc-cards">
					<?php while ( $q->have_posts() ) : $q->the_post(); fc_card(); endwhile; wp_reset_postdata(); ?>
				</div>
				<?php do_action( 'fc_after_cards', $b['id'], $b['cert'] ); ?>
				<?php fc_pager( (int) $q->max_num_pages, max( 1, (int) fc_get( $b['param'] ) ), $b['param'], '#' . $b['id'] ); ?>
			<?php else : ?>
				<p class="fc-empty"><?php esc_html_e( 'Tidak ada pelatihan yang cocok dengan pencarian Anda.', 'fresh-consultant' ); ?></p>
			<?php endif; ?>
		</div>
	</section>
<?php endforeach; ?>
<?php do_action( 'fc_after_archive_blocks' ); ?>
<?php get_footer(); ?>
