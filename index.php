<?php get_header(); ?>
<div class="fc-container fc-main fc-posts">
	<?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
		<article <?php post_class( 'fc-entry' ); ?>>
			<h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
			<?php the_excerpt(); ?>
		</article>
	<?php endwhile; the_posts_pagination(); else : ?>
		<p class="fc-empty"><?php esc_html_e( 'Belum ada konten.', 'fresh-consultant' ); ?></p>
	<?php endif; ?>
</div>
<?php get_footer(); ?>
