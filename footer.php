</main>
<footer class="fc-footer">
	<div class="fc-container">
		<div class="fc-footer__top">
			<div>
				<?php fc_logo( true ); ?>
				<p class="fc-company"><?php echo esc_html( fc_opt( 'company_name' ) ); ?></p>
				<p class="fc-addr"><?php echo esc_html( fc_opt( 'address' ) ); ?></p>
				<div class="fc-certs">
					<?php if ( fc_img_url( 'badge_alpk3' ) ) : ?>
					<div><span><?php esc_html_e( 'Terdaftar di', 'fresh-consultant' ); ?></span><div class="fc-certs__row"><img src="<?php echo esc_url( fc_img_url( 'badge_alpk3' ) ); ?>" alt="ALPK3 Indonesia" loading="lazy"></div></div>
					<?php endif; ?>
					<?php if ( fc_img_url( 'badge_iso1' ) || fc_img_url( 'badge_iso2' ) ) : ?>
					<div><span><?php esc_html_e( 'Tersertifikasi', 'fresh-consultant' ); ?></span><div class="fc-certs__row">
						<?php if ( fc_img_url( 'badge_iso1' ) ) : ?><img src="<?php echo esc_url( fc_img_url( 'badge_iso1' ) ); ?>" alt="ISO 9001:2015" loading="lazy"><?php endif; ?>
						<?php if ( fc_img_url( 'badge_iso2' ) ) : ?><img src="<?php echo esc_url( fc_img_url( 'badge_iso2' ) ); ?>" alt="ISO 45001:2018" loading="lazy"><?php endif; ?>
					</div></div>
					<?php endif; ?>
				</div>
			</div>
			<nav aria-label="<?php esc_attr_e( 'Navigasi footer', 'fresh-consultant' ); ?>">
				<h3><?php esc_html_e( 'Navigasi', 'fresh-consultant' ); ?></h3>
				<?php wp_nav_menu( array( 'theme_location' => 'footer', 'container' => false, 'menu_class' => 'fc-footer__nav', 'fallback_cb' => 'fc_fallback_menu', 'depth' => 1 ) ); ?>
			</nav>
			<div>
				<h3><?php esc_html_e( 'Butuh bantuan?', 'fresh-consultant' ); ?></h3>
				<?php if ( fc_opt( 'phone' ) ) : ?>
				<div class="fc-contact"><span class="fc-contact__ic"><?php echo fc_icon( 'phone' ); // phpcs:ignore ?></span><div><strong>Kontak</strong><small><a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', fc_opt( 'phone' ) ) ); ?>"><?php echo esc_html( fc_opt( 'phone' ) ); ?></a></small></div></div>
				<?php endif; ?>
				<?php if ( fc_opt( 'email' ) ) : ?>
				<div class="fc-contact"><span class="fc-contact__ic"><?php echo fc_icon( 'mail' ); // phpcs:ignore ?></span><div><strong>Email</strong><small><a href="mailto:<?php echo esc_attr( fc_opt( 'email' ) ); ?>"><?php echo esc_html( fc_opt( 'email' ) ); ?></a></small></div></div>
				<?php endif; ?>
			</div>
		</div>
		<div class="fc-footer__bottom">
			<span>Copyright <?php echo esc_html( wp_date( 'Y' ) ); ?>. <?php echo esc_html( fc_opt( 'company_name' ) ); ?></span>
			<div class="fc-social"><?php echo fc_social(); // phpcs:ignore WordPress.Security.EscapeOutput ?></div>
		</div>
	</div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
