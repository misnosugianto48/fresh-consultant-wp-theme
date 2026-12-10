<?php get_header(); ?>
<div class="fc-container fc-main">
	<?php while ( have_posts() ) : the_post(); ?>
		<article <?php post_class( 'fc-entry' ); ?>>
			<h1><?php the_title(); ?></h1>
			<div class="fc-prose"><?php the_content(); ?></div>
		</article>
	<?php endwhile; ?>
</div>
<?php get_footer(); ?>
