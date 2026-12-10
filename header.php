<?php
$overlay = is_post_type_archive( 'pelatihan' );
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link screen-reader-text" href="#main"><?php esc_html_e( 'Lewati ke konten', 'fresh-consultant' ); ?></a>
<header class="fc-header<?php echo $overlay ? ' fc-header--overlay' : ''; ?>">
	<div class="fc-container fc-header__in">
		<?php fc_logo( $overlay ); ?>
		<nav class="fc-nav" id="fc-nav" aria-label="<?php esc_attr_e( 'Menu utama', 'fresh-consultant' ); ?>">
			<?php wp_nav_menu( array( 'theme_location' => 'primary', 'container' => false, 'menu_class' => 'fc-menu', 'fallback_cb' => 'fc_fallback_menu', 'depth' => 2 ) ); ?>
		</nav>
		<div class="fc-header__tools">
			<button type="button" class="fc-icon-btn" id="fc-search-toggle" aria-expanded="false" aria-controls="fc-search-pop" aria-label="<?php esc_attr_e( 'Cari pelatihan', 'fresh-consultant' ); ?>"><?php echo fc_icon( 'search' ); // phpcs:ignore ?></button>
			<?php $cta = fc_opt( 'contact_url' ) ?: home_url( '/kontak/' ); ?>
			<a class="fc-btn fc-header__cta" href="<?php echo esc_url( $cta ); ?>"><?php esc_html_e( 'Hubungi Kami', 'fresh-consultant' ); ?></a>
			<button type="button" class="fc-icon-btn fc-burger" id="fc-burger" aria-expanded="false" aria-controls="fc-nav" aria-label="<?php esc_attr_e( 'Buka menu', 'fresh-consultant' ); ?>"><?php echo fc_icon( 'menu' ); // phpcs:ignore ?></button>
		</div>
	</div>
	<form class="fc-search-pop" id="fc-search-pop" role="search" method="get" action="<?php echo esc_url( get_post_type_archive_link( 'pelatihan' ) ); ?>">
		<label class="screen-reader-text" for="fc-hs"><?php esc_html_e( 'Cari pelatihan', 'fresh-consultant' ); ?></label>
		<input class="fc-input" id="fc-hs" type="search" name="s_q" placeholder="<?php esc_attr_e( 'Cari pelatihan atau kompetensi...', 'fresh-consultant' ); ?>">
	</form>
</header>
<main id="main">
