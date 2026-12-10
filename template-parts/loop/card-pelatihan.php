<?php
/**
 * Card pelatihan.
 *
 * @package fresh-consultant
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$id   = get_the_ID();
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
