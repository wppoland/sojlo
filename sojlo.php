<?php
/**
 * Plugin Name:       Sojlo - Minimum Order for WooCommerce
 * Plugin URI:        https://plogins.com/sojlo/
 * Description:        Set minimum and maximum quantity and order-total rules, enforced at cart and checkout.
 * Version:           1.1.10
 * Requires at least: 6.5
 * Requires PHP:      8.1
 * Requires Plugins:  woocommerce
 * Author:            WPPoland.com
 * Author URI:        https://wppoland.com
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       sojlo
 * Domain Path:       /languages
 * WC requires at least: 8.0
 * WC tested up to: 11.2
 *
 * @package Minimum
 */

declare(strict_types=1);

namespace Minimum;

defined( 'ABSPATH' ) || exit;

const VERSION     = '1.1.10';
const PLUGIN_FILE = __FILE__;
const PLUGIN_DIR  = __DIR__;

define( 'MINIMUM_DIR', plugin_dir_path( __FILE__ ) );
define( 'MINIMUM_URL', plugin_dir_url( __FILE__ ) );

require_once __DIR__ . '/autoload.php';

// HPOS + cart/checkout blocks compatibility.
add_action(
	'before_woocommerce_init',
	static function (): void {
		if ( class_exists( \Automattic\WooCommerce\Utilities\FeaturesUtil::class ) ) {
			\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'custom_order_tables', __FILE__, true );
			\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'cart_checkout_blocks', __FILE__, true );
		}
	}
);

add_action(
	'plugins_loaded',
	static function (): void {
		if ( ! class_exists( 'WooCommerce' ) ) {
			add_action(
				'admin_notices',
				static function (): void {
					echo '<div class="notice notice-error"><p>';
					echo esc_html__( 'Sojlo - Minimum Order for WooCommerce requires WooCommerce to be active.', 'sojlo' );
					echo '</p></div>';
				}
			);
			return;
		}

		// Boot on init:0 so translation calls never fire at plugins_loaded scope.
		add_action(
			'init',
			static function (): void {
				Plugin::instance()->boot();
			},
			0
		);
	},
	10
);
