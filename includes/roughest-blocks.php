<?php
/* RoughEst - Instant Estimate Calculator / Built By ConnorOnTheWeb */

if ( ! defined( 'ABSPATH' ) ) {
  exit;
}

/**
 * Register both block types and the editor script.
 * Runs on init at priority 10, after roughest_register_assets (priority 10 default,
 * but added earlier in load order since roughest-scripts.php is required first).
 */
function roughest_register_blocks() {
  if ( ! function_exists( 'register_block_type' ) ) {
    return;
  }

  wp_register_script(
    'roughest-blocks-editor',
    plugin_dir_url( ROUGHEST_PLUGIN_FILE ) . 'blocks/editor.js',
    array( 'wp-blocks', 'wp-element', 'wp-components', 'wp-block-editor', 'wp-i18n' ),
    ROUGHEST_VERSION,
    true
  );

  // Sqft Calculator Block
  register_block_type(
    'roughest/sqft-calculator',
    array(
      'editor_script'   => 'roughest-blocks-editor',
      'style'           => 'roughest-style',
      'editor_style'    => 'roughest-style',
      'attributes'      => array(
        'title'         => array( 'type' => 'string', 'default' => 'Rough Estimate' ),
        'description'   => array( 'type' => 'string', 'default' => 'Type in some numbers to get a rough estimate' ),
        'val_1'         => array( 'type' => 'string', 'default' => 'Length' ),
        'val_2'         => array( 'type' => 'string', 'default' => 'Width' ),
        'output_title'  => array( 'type' => 'string', 'default' => 'Price Range:' ),
        'multiplier'    => array( 'type' => 'number', 'default' => 70 ),
        'range_low'     => array( 'type' => 'string', 'default' => '0.6' ),
        'range_high'    => array( 'type' => 'string', 'default' => '1.2' ),
        'error_message' => array( 'type' => 'string', 'default' => 'Please add two values' ),
        'disclaimer'    => array( 'type' => 'string', 'default' => '*This is an auto-generated price range for your convenience. Please contact us for a precise quote.' ),
        'currency'      => array( 'type' => 'string', 'default' => '$' ),
      ),
      'render_callback' => 'roughest_render_sqft_block',
    )
  );

  // Run Calculator Block
  register_block_type(
    'roughest/run-calculator',
    array(
      'editor_script'   => 'roughest-blocks-editor',
      'style'           => 'roughest-style',
      'editor_style'    => 'roughest-style',
      'attributes'      => array(
        'title'         => array( 'type' => 'string', 'default' => 'Rough Estimate' ),
        'description'   => array( 'type' => 'string', 'default' => 'Type in a number to get a rough estimate' ),
        'val_1'         => array( 'type' => 'string', 'default' => 'Length' ),
        'output_title'  => array( 'type' => 'string', 'default' => 'Price Range:' ),
        'multiplier'    => array( 'type' => 'number', 'default' => 70 ),
        'range_low'     => array( 'type' => 'string', 'default' => '0.6' ),
        'range_high'    => array( 'type' => 'string', 'default' => '1.2' ),
        'error_message' => array( 'type' => 'string', 'default' => 'Please add a value' ),
        'disclaimer'    => array( 'type' => 'string', 'default' => '*This is an auto-generated price range for your convenience. Please contact us for a precise quote.' ),
        'currency'      => array( 'type' => 'string', 'default' => '$' ),
      ),
      'render_callback' => 'roughest_render_run_block',
    )
  );
}
add_action( 'init', 'roughest_register_blocks' );


/**
 * Render callback for the Sqft Calculator block.
 * Outputs the same HTML structure as RoughEst_Sqft_Widget so main.js works
 * for both widgets and blocks without modification.
 *
 * @param array $attributes Block attributes.
 * @return string Rendered HTML.
 */
function roughest_render_sqft_block( $attributes ) {
  static $sqft_instance = 0;
  $sqft_instance++;
  $block_id = 'roughest_block_sqft-' . $sqft_instance;

  ob_start();
  ?>
  <div class="roughest-widget-container">

    <?php if ( ! empty( $attributes['title'] ) ) : ?>
      <h3><?php echo esc_html( $attributes['title'] ); ?></h3>
    <?php endif; ?>

    <?php if ( ! empty( $attributes['description'] ) ) : ?>
      <p><?php echo esc_html( $attributes['description'] ); ?></p>
    <?php endif; ?>

    <form action="" onsubmit="return false;">
      <div class="roughest-fields">
        <div class="roughest-field">
          <label for="val-1-<?php echo esc_attr( $block_id ); ?>"><?php echo esc_html( $attributes['val_1'] ); ?></label>
          <input id="val-1-<?php echo esc_attr( $block_id ); ?>" class="roughest-inputs" type="number" />
        </div>
        <div class="roughest-field">
          <label for="val-2-<?php echo esc_attr( $block_id ); ?>"><?php echo esc_html( $attributes['val_2'] ); ?></label>
          <input id="val-2-<?php echo esc_attr( $block_id ); ?>" class="roughest-inputs" type="number" />
        </div>
      </div>

      <p><?php echo esc_html( $attributes['output_title'] ); ?> <strong id="range-<?php echo esc_attr( $block_id ); ?>"></strong></p>

      <input
        id="calculate-<?php echo esc_attr( $block_id ); ?>"
        data-widget-id="<?php echo esc_attr( $block_id ); ?>"
        type="button"
        value="<?php esc_attr_e( 'Calculate', 'roughest' ); ?>"
      />

      <div class="roughest-notes">
        <p id="validation-<?php echo esc_attr( $block_id ); ?>" class="roughest-display-none roughest-warning-text"><?php echo esc_html( $attributes['error_message'] ); ?></p>
        <p id="disclaimer-<?php echo esc_attr( $block_id ); ?>" class="roughest-display-none"><?php echo esc_html( $attributes['disclaimer'] ); ?></p>
      </div>

      <div class="roughest-hidden-inputs">
        <input class="roughest-unique-sqft" type="text" value="<?php echo esc_attr( $block_id ); ?>" />
        <input id="mult-<?php echo esc_attr( $block_id ); ?>" type="number" value="<?php echo esc_attr( $attributes['multiplier'] ); ?>" />
        <input id="range-low-<?php echo esc_attr( $block_id ); ?>" type="number" value="<?php echo esc_attr( $attributes['range_low'] ); ?>" />
        <input id="range-high-<?php echo esc_attr( $block_id ); ?>" type="number" value="<?php echo esc_attr( $attributes['range_high'] ); ?>" />
        <input id="currency-<?php echo esc_attr( $block_id ); ?>" type="text" value="<?php echo esc_attr( $attributes['currency'] ); ?>" />
      </div>

    </form>
  </div>
  <?php
  return ob_get_clean();
}


/**
 * Render callback for the Run Calculator block.
 *
 * @param array $attributes Block attributes.
 * @return string Rendered HTML.
 */
function roughest_render_run_block( $attributes ) {
  static $run_instance = 0;
  $run_instance++;
  $block_id = 'roughest_block_run-' . $run_instance;

  ob_start();
  ?>
  <div class="roughest-widget-container">

    <?php if ( ! empty( $attributes['title'] ) ) : ?>
      <h3><?php echo esc_html( $attributes['title'] ); ?></h3>
    <?php endif; ?>

    <?php if ( ! empty( $attributes['description'] ) ) : ?>
      <p><?php echo esc_html( $attributes['description'] ); ?></p>
    <?php endif; ?>

    <form action="" onsubmit="return false;">
      <div class="roughest-field">
        <label for="val-1-<?php echo esc_attr( $block_id ); ?>"><?php echo esc_html( $attributes['val_1'] ); ?></label>
        <input id="val-1-<?php echo esc_attr( $block_id ); ?>" class="roughest-inputs" type="number" />
      </div>

      <p><?php echo esc_html( $attributes['output_title'] ); ?> <strong id="range-<?php echo esc_attr( $block_id ); ?>"></strong></p>

      <input
        id="calculate-<?php echo esc_attr( $block_id ); ?>"
        data-widget-id="<?php echo esc_attr( $block_id ); ?>"
        type="button"
        value="<?php esc_attr_e( 'Calculate', 'roughest' ); ?>"
      />

      <div class="roughest-notes">
        <p id="validation-<?php echo esc_attr( $block_id ); ?>" class="roughest-display-none roughest-warning-text"><?php echo esc_html( $attributes['error_message'] ); ?></p>
        <p id="disclaimer-<?php echo esc_attr( $block_id ); ?>" class="roughest-display-none"><?php echo esc_html( $attributes['disclaimer'] ); ?></p>
      </div>

      <div class="roughest-hidden-inputs">
        <input class="roughest-unique-run" type="text" value="<?php echo esc_attr( $block_id ); ?>" />
        <input id="mult-<?php echo esc_attr( $block_id ); ?>" type="number" value="<?php echo esc_attr( $attributes['multiplier'] ); ?>" />
        <input id="range-low-<?php echo esc_attr( $block_id ); ?>" type="number" value="<?php echo esc_attr( $attributes['range_low'] ); ?>" />
        <input id="range-high-<?php echo esc_attr( $block_id ); ?>" type="number" value="<?php echo esc_attr( $attributes['range_high'] ); ?>" />
        <input id="currency-<?php echo esc_attr( $block_id ); ?>" type="text" value="<?php echo esc_attr( $attributes['currency'] ); ?>" />
      </div>

    </form>
  </div>
  <?php
  return ob_get_clean();
}
