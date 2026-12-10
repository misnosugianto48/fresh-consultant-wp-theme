<?php get_header(); ?>
<div class="fc-container fc-404">
	<h1>404</h1>
	<p><?php esc_html_e( 'Halaman yang Anda cari tidak ditemukan.', 'fresh-consultant' ); ?></p>
	<a class="fc-btn" href="<?php echo esc_url( get_post_type_archive_link( 'pelatihan' ) ); ?>"><?php esc_html_e( 'Lihat Program Pelatihan', 'fresh-consultant' ); ?></a>
</div>
<?php get_footer(); ?>
