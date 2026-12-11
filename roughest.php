<?php
/**
 * Plugin Name:       RoughEst Instant Estimate Calculator
 * Plugin URI:        https://connorontheweb.com/wordpress/roughest
 * Description:       RoughEst Instant Estimate Calculator allows website visitors to easily and instantly calculate a rough price range estimate for your services.
 * Version:           1.2.0
 * Requires at least: 5.8
 * Requires PHP:      7.4
 * Author:            ConnorOnTheWeb
 * Author URI:        https://connorontheweb.com
 * License:           GPLv2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       roughest-instant-estimate-calculator
 */

// Exit if accessed directly
if ( ! defined( 'ABSPATH' ) ) {
  exit;
}

define( 'ROUGHEST_VERSION', '1.2.0' );
define( 'ROUGHEST_PLUGIN_FILE', __FILE__ );
define( 'ROUGHEST_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );

// Shared calculator markup (used by both widgets and blocks)
require_once ROUGHEST_PLUGIN_DIR . 'includes/roughest-markup.php';

// Load Scripts
require_once ROUGHEST_PLUGIN_DIR . 'includes/roughest-scripts.php';

// Load Widget Classes
require_once ROUGHEST_PLUGIN_DIR . 'includes/roughest-class.php';

// Load Blocks
require_once ROUGHEST_PLUGIN_DIR . 'includes/roughest-blocks.php';

// Register Widgets
function roughest_register_widgets() {
  register_widget( 'RoughEst_Sqft_Widget' );
  register_widget( 'RoughEst_Run_Widget' );
}
add_action( 'widgets_init', 'roughest_register_widgets' );
