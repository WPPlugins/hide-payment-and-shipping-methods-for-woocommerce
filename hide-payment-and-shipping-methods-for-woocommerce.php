<?php
/**
 * Plugin Name: WMGRs Hide Payment & Shipping Methods by User Role for WooCommerce
 * Plugin URI: https://woomanagers.com/extensions/payment-shipping-methods-by-role-for-woocommerce/
 * Description: Hide or disable payment methods and shipping methods by user role (and for guests). Let wholesale customers pay by bank transfer while retail pays by card, and give each group its own shipping options.
 * Version: 1.0.0
 * Requires at least: 5.6
 * Requires PHP: 7.4
 * Requires Plugins: woocommerce
 * WC requires at least: 4.0
 * WC tested up to: 11.1
 * Author: WooManagers (WMGRs)
 * Author URI: https://woomanagers.com/
 * License: GPL-2.0+
 * License URI: http://www.gnu.org/licenses/gpl-2.0.txt
 * Text Domain: hide-payment-and-shipping-methods-for-woocommerce
 * Domain Path: /languages/
 */

defined( 'ABSPATH' ) || exit;

if ( ! defined( 'WMPSR_VERSION' ) ) {
	define( 'WMPSR_VERSION', '1.0.0' );
}

if ( ! defined( 'WMPSR_PLUGIN_DIR' ) ) {
	define( 'WMPSR_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
}

/**
 * Declare compatibility with HPOS (we don't touch order storage) and the
 * block-based Cart & Checkout (both filters run through the Store API).
 */
add_action( 'before_woocommerce_init', function () {
	if ( class_exists( \Automattic\WooCommerce\Utilities\FeaturesUtil::class ) ) {
		\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'custom_order_tables', __FILE__, true );
		\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'cart_checkout_blocks', __FILE__, true );
	}
} );

add_action( 'plugins_loaded', function () {

	// Safety net in addition to the "Requires Plugins" header: if WooCommerce
	// is not loaded, the plugin does nothing except show this notice.
	if ( ! class_exists( 'WooCommerce' ) ) {
		add_action( 'admin_notices', function () {
			if ( ! current_user_can( 'activate_plugins' ) ) {
				return;
			}
			echo '<div class="notice notice-error"><p>';
			esc_html_e( 'WMGRs Hide Payment & Shipping Methods by User Role for WooCommerce requires WooCommerce to be installed and active.', 'hide-payment-and-shipping-methods-for-woocommerce' );
			echo '</p></div>';
		} );
		return;
	}

	// The Pro version replaces this plugin and reads the same settings, so
	// stand down when it is active to avoid duplicate menus and filters.
	if ( defined( 'WMPSR_PRO_VERSION' ) ) {
		return;
	}

	include_once WMPSR_PLUGIN_DIR . 'includes/class-wmpsr-settings.php';
	include_once WMPSR_PLUGIN_DIR . 'includes/class-wmpsr-filter.php';

	new WMPSR_Filter();

	if ( is_admin() ) {
		include_once WMPSR_PLUGIN_DIR . 'includes/class-wmpsr-admin.php';
		new WMPSR_Admin();
	}
}, 20 );
