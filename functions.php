<?php
/**
 * Fresh Consultant theme bootstrap.
 *
 * @package fresh-consultant
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
define( 'FC_VERSION', '1.0.0' );
foreach ( array( 'theme-setup', 'post-types', 'template-functions', 'enqueue', 'registration', 'defaults' ) as $fc_file ) {
	require_once get_template_directory() . '/inc/' . $fc_file . '.php';
}
