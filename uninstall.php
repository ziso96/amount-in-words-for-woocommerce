<?php
/**
 * Removes the plugin settings.
 *
 * @package Amount_In_Words
 */

defined( 'WP_UNINSTALL_PLUGIN' ) || exit;

foreach ( array( 'aiw_language', 'aiw_customer', 'aiw_admin', 'aiw_show_zero' ) as $aiw_option ) {
	delete_option( $aiw_option );
}
