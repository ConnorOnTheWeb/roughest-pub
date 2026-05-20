<?php
/* RoughEst - Instant Estimate Calculator / Built By ConnorOnTheWeb */

// Register scripts/styles early so block registration can reference handles
function roughest_register_assets() {
  wp_register_style(
    'roughest-main-style',
    plugins_url( '/css/style.css', __FILE__ ),
    array(),
    ROUGHEST_VERSION
  );
  wp_register_script(
    'roughest-main-script',
    plugins_url( '/js/main.js', __FILE__ ),
    array(),
    ROUGHEST_VERSION,
    true // load in footer
  );
}
add_action( 'init', 'roughest_register_assets' );

// Enqueue on the frontend
function roughest_enqueue_assets() {
  wp_enqueue_style( 'roughest-main-style' );
  wp_enqueue_script( 'roughest-main-script' );
}
add_action( 'wp_enqueue_scripts', 'roughest_enqueue_assets' );
