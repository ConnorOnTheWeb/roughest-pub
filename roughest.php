<?php
/*
Plugin Name: RoughEst Instant Estimate Calculator
Plugin URI: https://connorontheweb.com/apps/plugins/roughest
Description: RoughEst Instant Estimate Calculator allows website visitors to easily and instantly calculate a rough price range estimate for your services.
Version: 1.1.0
Author: ConnorOnTheWeb
Author URI: https://connorontheweb.com
License: GPLv2
License URI: https://www.gnu.org/licenses/gpl-2.0.html
Text Domain: roughest
Domain Path: /languages
*/

// Exit if accessed directly
if ( ! defined( 'ABSPATH' ) ) {
  exit;
}

define( 'ROUGHEST_VERSION', '1.1.0' );
define( 'ROUGHEST_PLUGIN_FILE', __FILE__ );

// Load Scripts
require_once plugin_dir_path( __FILE__ ) . 'includes/roughest-scripts.php';

// Load Widget Classes
require_once plugin_dir_path( __FILE__ ) . 'includes/roughest-class.php';

// Load Blocks
require_once plugin_dir_path( __FILE__ ) . 'includes/roughest-blocks.php';

// Register Widgets
function roughest_register_sqft_widget() {
  register_widget( 'RoughEst_Sqft_Widget' );
}
function roughest_register_run_widget() {
  register_widget( 'RoughEst_Run_Widget' );
}

add_action( 'widgets_init', 'roughest_register_sqft_widget' );
add_action( 'widgets_init', 'roughest_register_run_widget' );