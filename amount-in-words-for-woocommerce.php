<?php
/**
 * Plugin Name:          Amount in Words for WooCommerce
 * Description:          Writes the order total in words, for example "On iki manat əlli qəpik" or "Twelve dollars and fifty cents", on order pages, in emails and on the admin order screen.
 * Version:              1.1.0
 * Requires at least:    6.5
 * Requires PHP:         8.1
 * Requires Plugins:     woocommerce
 * Author:               Zulfu Isayev
 * Author URI:           https://zulfu.bulud.site
 * License:              GPL-2.0-or-later
 * License URI:          https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:          amount-in-words-for-woocommerce
 * Domain Path:          /languages
 *
 * @package Amount_In_Words
 */

namespace Zulfu\AmountInWords;

defined( 'ABSPATH' ) || exit;

const VERSION = '1.1.0';

require_once __DIR__ . '/includes/class-azerbaijani-words.php';
require_once __DIR__ . '/includes/class-english-words.php';
require_once __DIR__ . '/includes/class-russian-words.php';
require_once __DIR__ . '/includes/class-formatter.php';
require_once __DIR__ . '/includes/class-settings.php';
require_once __DIR__ . '/includes/class-order-display.php';

// Works with the new order tables (HPOS) and with the block checkout.
add_action(
	'before_woocommerce_init',
	static function () {
		if ( class_exists( \Automattic\WooCommerce\Utilities\FeaturesUtil::class ) ) {
			\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'custom_order_tables', __FILE__, true );
			\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'cart_checkout_blocks', __FILE__, true );
		}
	}
);

add_action(
	'init',
	static function () {
		load_plugin_textdomain( 'amount-in-words-for-woocommerce', false, dirname( plugin_basename( __FILE__ ) ) . '/languages' );
	}
);

add_action(
	'plugins_loaded',
	static function () {
		if ( class_exists( 'WooCommerce' ) ) {
			Settings::register();
			Order_Display::register();
		}
	}
);

add_filter(
	'plugin_action_links_' . plugin_basename( __FILE__ ),
	static function ( $links ) {
		$url = admin_url( 'admin.php?page=wc-settings&tab=general#aiw_language' );
		array_unshift( $links, '<a href="' . esc_url( $url ) . '">' . esc_html__( 'Settings', 'amount-in-words-for-woocommerce' ) . '</a>' );
		return $links;
	}
);
