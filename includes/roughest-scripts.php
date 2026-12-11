<?php
/* RoughEst - Instant Estimate Calculator / Built By ConnorOnTheWeb */

if ( ! defined( 'ABSPATH' ) ) {
  exit;
}

/**
 * Register scripts/styles. Runs on init before the blocks are registered,
 * because block.json refers to these handles.
 */
function roughest_register_assets() {
  wp_register_style(
    'roughest-main-style',
    plugins_url( 'css/style.css', __FILE__ ),
    array(),
    ROUGHEST_VERSION
  );

  wp_register_script(
    'roughest-main-script',
    plugins_url( 'js/main.js', __FILE__ ),
    array(),
    ROUGHEST_VERSION,
    true // load in footer
  );

  wp_register_script(
    'roughest-blocks-editor',
    plugins_url( 'blocks/editor.js', ROUGHEST_PLUGIN_FILE ),
    array( 'wp-blocks', 'wp-element', 'wp-components', 'wp-block-editor', 'wp-i18n' ),
    ROUGHEST_VERSION,
    true
  );

  if ( function_exists( 'wp_set_script_translations' ) ) {
    wp_set_script_translations( 'roughest-blocks-editor', 'roughest-instant-estimate-calculator' );
  }
}
add_action( 'init', 'roughest_register_assets', 5 );

/**
 * Enqueue the frontend assets.
 * Blocks enqueue their own assets when they render, so the assets load here
 * only when a classic RoughEst widget is active in a sidebar.
 */
function roughest_enqueue_widget_assets() {
  if ( is_active_widget( false, false, 'roughest_widget_sqft', true )
    || is_active_widget( false, false, 'roughest_widget_run', true ) ) {
    roughest_enqueue_frontend_assets();
  }
}
add_action( 'wp_enqueue_scripts', 'roughest_enqueue_widget_assets' );

/**
 * Enqueue the frontend style and script. Safe to call more than once.
 */
function roughest_enqueue_frontend_assets() {
  wp_enqueue_style( 'roughest-main-style' );
  wp_enqueue_script( 'roughest-main-script' );
}
