<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function fc_opt( $key, $default = '' ) {
	$f = fc_customizer_fields();
	if ( '' === $default && isset( $f[ $key ] ) ) {
		$default = $f[ $key ][2];
	}
	return get_theme_mod( 'fc_' . $key, $default );
}

function fc_img_url( $key, $size = 'full' ) {
	$id = (int) fc_opt( $key );
	return $id ? wp_get_attachment_image_url( $id, $size ) : '';
}

function fc_icon( $name ) {
	$s = 'viewBox="0 0 24 24" class="fc-icon" aria-hidden="true" focusable="false"';
	$st = ' fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"';
	$i = array(
		'search'        => "<svg $s$st><circle cx='11' cy='11' r='7'/><path d='m20 20-3.500-3.500'/></svg>",
		'chevron-down'  => "<svg $s$st><path d='m6 9 6 6 6-6'/></svg>",
		'chevron-up'    => "<svg $s$st><path d='m6 15 6-6 6 6'/></svg>",
		'chevron-right' => "<svg $s$st><path d='m9 6 6 6-6 6'/></svg>",
		'chevron-left'  => "<svg $s$st><path d='m15 6-6 6 6 6'/></svg>",
		'calendar'      => "<svg $s$st><rect x='4' y='5' width='16' height='15' rx='2'/><path d='M8 3v4M16 3v4M4 10h16'/></svg>",
		'book'          => "<svg $s$st><path d='M5 4h11a3 3 0 0 1 3 3v13H8a3 3 0 0 1-3-3z'/><path d='M5 17a3 3 0 0 1 3-3h11'/></svg>",
		'pin'           => "<svg $s$st><path d='M12 21s7-6.200 7-11.500a7 7 0 1 0-14 0C5 14.800 12 21 12 21z'/><circle cx='12' cy='9.500' r='2.500'/></svg>",
		'check'         => "<svg $s$st><circle cx='12' cy='12' r='9'/><path d='m8 12.500 2.700 2.700L16 9.500'/></svg>",
		'phone'         => "<svg $s$st><path d='M5 4h4l2 5-2.500 1.500a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2z'/></svg>",
		'mail'          => "<svg $s$st><rect x='3' y='5' width='18' height='14' rx='2'/><path d='m3 7 9 6 9-6'/></svg>",
		'menu'          => "<svg $s$st><path d='M4 7h16M4 12h16M4 17h16'/></svg>",
		'linkedin'      => "<svg $s fill='currentColor'><path d='M4.980 3.500a2.500 2.500 0 1 1 0 5 2.500 2.500 0 0 1 0-5zM3 9.500h4V21H3zM9.500 9.500h3.800v1.600h.1c.5-1 1.800-2 3.800-2 4 0 4.800 2.600 4.800 6V21h-4v-5c0-1.200 0-2.800-1.700-2.800s-2 1.300-2 2.700V21h-4z'/></svg>",
		'instagram'     => "<svg $s$st><rect x='4' y='4' width='16' height='16' rx='5'/><circle cx='12' cy='12' r='3.500'/><circle cx='17' cy='7' r='.8' fill='currentColor'/></svg>",
		'facebook'      => "<svg $s fill='currentColor'><path d='M14 8V6.500c0-.8.200-1.200 1.300-1.200H17V2h-2.600C11.400 2 10 3.700 10 6v2H7.500v3.500H10V22h4V11.500h2.600L17 8z'/></svg>",
		'youtube'       => "<svg $s fill='currentColor'><rect x='2' y='5' width='20' height='14' rx='4'/><path d='m10 9 5 3-5 3z' fill='#1E4DA8'/></svg>",
		'tiktok'        => "<svg $s fill='currentColor'><path d='M16.600 2h-3.200v13.300a2.800 2.800 0 1 1-2.800-2.800c.3 0 .6 0 .8.100V9.300a6 6 0 1 0 5.200 5.900V8.800a7 7 0 0 0 4 1.300V6.900a4 4 0 0 1-4-4z'/></svg>",
	);
	return $i[ $name ] ?? '';
}

function fc_logo( $light = false ) {
	$url = $light ? fc_img_url( 'logo_light' ) : '';
	$cls = 'fc-logo' . ( $url ? ' fc-logo--light' : '' );
	echo '<a class="' . esc_attr( $cls ) . '" href="' . esc_url( home_url( '/' ) ) . '" rel="home">';
	if ( $url ) {
		echo '<img src="' . esc_url( $url ) . '" alt="' . esc_attr( get_bloginfo( 'name' ) ) . '">';
	} elseif ( has_custom_logo() ) {
		$id = get_theme_mod( 'custom_logo' );
		echo wp_get_attachment_image( $id, 'full', false, array( 'alt' => get_bloginfo( 'name' ) ) );
	} else {
		echo '<span class="fc-logo__text">' . esc_html( get_bloginfo( 'name' ) ) . '</span>';
	}
	echo '</a>';
}

function fc_fallback_menu( $args ) {
	$loc = $args['theme_location'] ?? 'primary';
	$h   = fn( $p ) => esc_url( home_url( '/' . $p . '/' ) );
	if ( 'footer' === $loc ) {
		$items = array( 'Beranda' => home_url( '/' ), 'Tentang Kami' => $h( 'tentang-kami' ), 'Kontak' => $h( 'kontak' ), 'Artikel' => $h( 'artikel' ), 'Aktivitas' => $h( 'aktivitas' ) );
		echo '<ul class="fc-footer__nav">';
		foreach ( $items as $l => $u ) {
			echo '<li><a href="' . esc_url( $u ) . '">' . esc_html( $l ) . '</a></li>';
		}
		echo '</ul>';
		return;
	}
	$arch = get_post_type_archive_link( 'pelatihan' );
	$on   = is_post_type_archive( 'pelatihan' ) || is_singular( 'pelatihan' );
	echo '<ul class="fc-menu"><li><a href="' . esc_url( home_url( '/' ) ) . '">Beranda</a></li>';
	echo '<li><a href="' . $h( 'tentang-kami' ) . '">Tentang Kami</a></li>';
	echo '<li class="menu-item-has-children' . ( $on ? ' current-menu-ancestor' : '' ) . '"><a href="' . esc_url( $arch ) . '">Pelatihan</a>';
	echo '<button type="button" class="fc-sub-toggle" aria-expanded="false" aria-label="' . esc_attr__( 'Buka submenu', 'fresh-consultant' ) . '">' . fc_icon( 'chevron-down' ) . '</button>';
	echo '<ul class="sub-menu"><li><a href="' . esc_url( $arch ) . '#sertifikasi">Sertifikasi</a></li><li><a href="' . esc_url( $arch ) . '#non-sertifikasi">Non Sertifikasi</a></li></ul></li>';
	echo '<li><a href="' . $h( 'artikel' ) . '">Artikel</a></li><li><a href="' . $h( 'aktivitas' ) . '">Aktivitas</a></li><li><a href="' . $h( 'kontak' ) . '">Kontak</a></li></ul>';
}

function fc_meta( $id, $key ) {
	return get_post_meta( $id, '_fc_' . $key, true );
}

function fc_lines( $text ) {
	return array_values( array_filter( array_map( 'trim', preg_split( '/\r\n|\r|\n/', (string) $text ) ) ) );
}

function fc_date_label( $id ) {
	$l = fc_meta( $id, 'tanggal_label' );
	if ( $l ) {
		return $l;
	}
	$d = fc_meta( $id, 'tanggal_mulai' );
	return $d ? wp_date( 'j F Y', strtotime( $d ) ) : '';
}

function fc_method_label( $id ) {
	return 'Offline' === fc_meta( $id, 'metode' ) ? 'Tatap Muka (Offline)' : 'Online';
}

function fc_thumb( $id, $size = 'fc-card' ) {
	if ( has_post_thumbnail( $id ) ) {
		return get_the_post_thumbnail( $id, $size, array( 'alt' => esc_attr( get_the_title( $id ) ), 'loading' => 'lazy' ) );
	}
	return '<svg viewBox="0 0 120 120" role="img" aria-label="" style="width:100%;height:100%"><rect width="120" height="120" fill="#E6ECF7"/><path d="M30 80l22-26 16 18 12-12 18 20z" fill="#B7C6E6"/><circle cx="42" cy="40" r="8" fill="#B7C6E6"/></svg>';
}

function fc_card( $id ) {
	$cats = get_the_terms( $id, 'kategori_pelatihan' );
	$cat  = $cats && ! is_wp_error( $cats ) ? $cats[0]->name : '';
	$loc  = fc_meta( $id, 'lokasi' );
	?>
	<a class="fc-card fc-reveal" href="<?php echo esc_url( get_permalink( $id ) ); ?>">
		<span class="fc-card__thumb"><?php echo fc_thumb( $id ); // phpcs:ignore WordPress.Security.EscapeOutput ?><span class="fc-badge"><?php echo esc_html( 'Offline' === fc_meta( $id, 'metode' ) ? 'Offline' : 'Online' ); ?></span></span>
		<span class="fc-card__body">
			<h3 class="fc-card__title"><?php echo esc_html( get_the_title( $id ) ); ?></h3>
			<?php if ( $cat || $loc ) : ?>
				<p class="fc-card__meta"><?php echo esc_html( $cat ); ?><?php echo $cat && $loc ? ' <span class="sep">|</span> ' : ''; ?><?php echo esc_html( $loc ); ?></p>
			<?php endif; ?>
			<?php if ( fc_date_label( $id ) ) : ?>
				<p class="fc-card__meta"><?php echo fc_icon( 'calendar' ); // phpcs:ignore WordPress.Security.EscapeOutput ?> <?php echo esc_html( fc_date_label( $id ) ); ?></p>
			<?php endif; ?>
		</span>
	</a>
	<?php
}

function fc_pager( $total, $current, $param, $anchor = '' ) {
	if ( $total < 2 ) {
		return;
	}
	$url = fn( $p ) => esc_url( add_query_arg( $param, $p ) . $anchor );
	echo '<nav class="fc-pager" aria-label="' . esc_attr__( 'Halaman', 'fresh-consultant' ) . '">';
	if ( $current > 1 ) {
		echo '<a class="is-arrow" href="' . $url( $current - 1 ) . '" aria-label="' . esc_attr__( 'Sebelumnya', 'fresh-consultant' ) . '">' . fc_icon( 'chevron-left' ) . '</a>'; // phpcs:ignore
	} else {
		echo '<span class="is-arrow is-disabled">' . fc_icon( 'chevron-left' ) . '</span>'; // phpcs:ignore
	}
	for ( $i = 1; $i <= $total; $i++ ) {
		if ( $i === $current ) {
			echo '<span class="is-current" aria-current="page">' . (int) $i . '</span>';
		} else {
			echo '<a href="' . $url( $i ) . '">' . (int) $i . '</a>'; // phpcs:ignore
		}
	}
	if ( $current < $total ) {
		echo '<a class="is-arrow" href="' . $url( $current + 1 ) . '" aria-label="' . esc_attr__( 'Berikutnya', 'fresh-consultant' ) . '">' . fc_icon( 'chevron-right' ) . '</a>'; // phpcs:ignore
	} else {
		echo '<span class="is-arrow is-disabled">' . fc_icon( 'chevron-right' ) . '</span>'; // phpcs:ignore
	}
	echo '</nav>';
}

function fc_get( $key ) {
	return isset( $_GET[ $key ] ) ? sanitize_text_field( wp_unslash( $_GET[ $key ] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
}

function fc_training_query( $certified, $paged ) {
	$meta = array( 'relation' => 'AND' );
	$meta[] = $certified
		? array( 'key' => '_fc_sertifikasi', 'value' => '1' )
		: array( 'relation' => 'OR', array( 'key' => '_fc_sertifikasi', 'compare' => 'NOT EXISTS' ), array( 'key' => '_fc_sertifikasi', 'value' => '1', 'compare' => '!=' ) );
	if ( fc_get( 'metode' ) ) {
		$meta[] = array( 'key' => '_fc_metode', 'value' => fc_get( 'metode' ) );
	}
	if ( fc_get( 'lokasi' ) ) {
		$meta[] = array( 'key' => '_fc_lokasi', 'value' => fc_get( 'lokasi' ) );
	}
	$args = array( 'post_type' => 'pelatihan', 'posts_per_page' => 12, 'paged' => max( 1, $paged ), 'meta_query' => $meta ); // phpcs:ignore WordPress.DB.SlowDBQuery
	if ( fc_get( 's_q' ) ) {
		$args['s'] = fc_get( 's_q' );
	}
	if ( fc_get( 'kategori' ) ) {
		$args['tax_query'] = array( array( 'taxonomy' => 'kategori_pelatihan', 'field' => 'slug', 'terms' => fc_get( 'kategori' ) ) ); // phpcs:ignore WordPress.DB.SlowDBQuery
	}
	switch ( fc_get( 'urut' ) ) {
		case 'judul':
			$args['orderby'] = 'title';
			$args['order']   = 'ASC';
			break;
		case 'tanggal':
			$args['meta_key'] = '_fc_tanggal_mulai'; // phpcs:ignore WordPress.DB.SlowDBQuery
			$args['orderby']  = 'meta_value';
			$args['order']    = 'ASC';
			break;
		default:
			$args['orderby'] = 'date';
			$args['order']   = 'DESC';
	}
	return new WP_Query( $args );
}

function fc_locations() {
	$ids = get_posts( array( 'post_type' => 'pelatihan', 'posts_per_page' => 200, 'fields' => 'ids' ) );
	$out = array();
	foreach ( $ids as $id ) {
		$l = fc_meta( $id, 'lokasi' );
		if ( $l ) {
			$out[ $l ] = $l;
		}
	}
	ksort( $out );
	return $out;
}

/* Render the 6 social icons that have a URL. */
function fc_social() {
	$nets = array( 'linkedin' => 'LinkedIn', 'instagram' => 'Instagram', 'facebook' => 'Facebook', 'youtube' => 'YouTube', 'tiktok' => 'TikTok' );
	$out  = '';
	foreach ( $nets as $k => $label ) {
		$u = fc_opt( 'social_' . $k );
		if ( $u ) {
			$out .= '<a href="' . esc_url( $u ) . '" target="_blank" rel="noopener noreferrer" aria-label="' . esc_attr( $label ) . '">' . fc_icon( $k ) . '</a>';
		}
	}
	return $out;
}

function fc_form_field( $name, $label, $opts = array() ) {
	$o  = wp_parse_args( $opts, array( 'type' => 'text', 'req' => false, 'ph' => '', 'value' => '', 'readonly' => false, 'autocomplete' => '' ) );
	$id = 'f-' . wp_unique_id();
	echo '<div class="fc-field"><label for="' . esc_attr( $id ) . '">' . esc_html( $label ) . ( $o['req'] ? ' <span class="fc-req" aria-hidden="true">*</span>' : '' ) . '</label>';
	$common = ' id="' . esc_attr( $id ) . '" name="' . esc_attr( $name ) . '" placeholder="' . esc_attr( $o['ph'] ) . '"' . ( $o['req'] ? ' required aria-required="true" data-required="1"' : '' ) . ( $o['readonly'] ? ' readonly' : '' ) . ' aria-describedby="' . esc_attr( $id ) . '-e"' . ( $o['autocomplete'] ? ' autocomplete="' . esc_attr( $o['autocomplete'] ) . '"' : '' );
	if ( 'textarea' === $o['type'] ) {
		echo '<textarea class="fc-textarea" rows="3"' . $common . '>' . esc_textarea( $o['value'] ) . '</textarea>'; // phpcs:ignore
	} else {
		echo '<input class="fc-input" type="' . esc_attr( $o['type'] ) . '" value="' . esc_attr( $o['value'] ) . '"' . $common . '>'; // phpcs:ignore
	}
	echo '<p class="fc-err" id="' . esc_attr( $id ) . '-e" role="alert"></p></div>';
}
