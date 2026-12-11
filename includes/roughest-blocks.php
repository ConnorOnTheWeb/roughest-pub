<?php
/* RoughEst - Instant Estimate Calculator / Built By ConnorOnTheWeb */

if ( ! defined( 'ABSPATH' ) ) {
  exit;
}

/**
 * Register both blocks from their block.json metadata.
 * The asset handles named in block.json are registered on init priority 5
 * (see roughest-scripts.php), before this runs.
 */
function roughest_register_blocks() {
  if ( ! function_exists( 'register_block_type' ) ) {
    return;
  }

  register_block_type(
    ROUGHEST_PLUGIN_DIR . 'blocks/sqft-calculator',
    array( 'render_callback' => 'roughest_render_sqft_block' )
  );

  register_block_type(
    ROUGHEST_PLUGIN_DIR . 'blocks/run-calculator',
    array( 'render_callback' => 'roughest_render_run_block' )
  );
}
add_action( 'init', 'roughest_register_blocks' );

/**
 * Render one calculator block.
 *
 * @param string $type       'sqft' or 'run'.
 * @param array  $attributes Block attributes.
 * @return string HTML.
 */
function roughest_render_calculator_block( $type, $attributes ) {
  static $counter = 0;
  $counter++;

  roughest_enqueue_frontend_assets();

  $block_id = 'roughest_block_' . $type . '-' . $counter;
  $wrapper  = function_exists( 'get_block_wrapper_attributes' )
    ? get_block_wrapper_attributes( array( 'class' => 'roughest-widget-container' ) )
    : 'class="roughest-widget-container"';

  $html  = '<div ' . $wrapper . '>';
  if ( ! empty( $attributes['title'] ) ) {
    $html .= '<h3>' . esc_html( $attributes['title'] ) . '</h3>';
  }
  if ( ! empty( $attributes['description'] ) ) {
    $html .= '<p>' . esc_html( $attributes['description'] ) . '</p>';
  }
  $html .= roughest_calculator_form( $type, $block_id, $attributes );
  $html .= '</div>';

  return $html;
}

/**
 * Render callback for the Sqft Calculator block.
 *
 * @param array $attributes Block attributes.
 * @return string Rendered HTML.
 */
function roughest_render_sqft_block( $attributes ) {
  return roughest_render_calculator_block( 'sqft', $attributes );
}

/**
 * Render callback for the Run Calculator block.
 *
 * @param array $attributes Block attributes.
 * @return string Rendered HTML.
 */
function roughest_render_run_block( $attributes ) {
  return roughest_render_calculator_block( 'run', $attributes );
}
