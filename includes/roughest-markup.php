<?php
/* RoughEst - Instant Estimate Calculator / Built By ConnorOnTheWeb */

if ( ! defined( 'ABSPATH' ) ) {
  exit;
}

/**
 * Allowed values for the low and high range selects.
 *
 * @return array{low: string[], high: string[]}
 */
function roughest_range_options() {
  return array(
    'low'  => array( '0.9', '0.8', '0.7', '0.6', '0.5', '0.4', '0.3', '0.2' ),
    'high' => array( '1.1', '1.2', '1.3', '1.4', '1.5', '1.6', '1.7', '1.8', '1.9' ),
  );
}

/**
 * Default settings for a calculator.
 *
 * @param string $type 'sqft' or 'run'.
 * @return array
 */
function roughest_calculator_defaults( $type ) {
  $is_sqft = ( 'sqft' === $type );

  return array(
    'title'         => __( 'Rough Estimate', 'roughest-instant-estimate-calculator' ),
    'description'   => $is_sqft
      ? __( 'Type in some numbers to get a rough estimate', 'roughest-instant-estimate-calculator' )
      : __( 'Type in a number to get a rough estimate', 'roughest-instant-estimate-calculator' ),
    'val_1'         => __( 'Length', 'roughest-instant-estimate-calculator' ),
    'val_2'         => __( 'Width', 'roughest-instant-estimate-calculator' ),
    'output_title'  => __( 'Price Range:', 'roughest-instant-estimate-calculator' ),
    'multiplier'    => 70,
    'range_low'     => '0.6',
    'range_high'    => '1.2',
    'error_message' => $is_sqft
      ? __( 'Please add two values', 'roughest-instant-estimate-calculator' )
      : __( 'Please add a value', 'roughest-instant-estimate-calculator' ),
    'disclaimer'    => __( '*This is an auto-generated price range for your convenience. Please contact us for a precise quote.', 'roughest-instant-estimate-calculator' ),
    'currency'      => '$',
  );
}

/**
 * Build the calculator form. main.js finds each calculator by the
 * .roughest-unique-{type} input and reads its settings from the hidden inputs.
 *
 * @param string $type     'sqft' or 'run'.
 * @param string $id       Unique id for this calculator on the page.
 * @param array  $settings Calculator settings (see roughest_calculator_defaults()).
 * @return string HTML.
 */
function roughest_calculator_form( $type, $id, $settings ) {
  $settings = wp_parse_args( $settings, roughest_calculator_defaults( $type ) );
  $currency = ( '' !== (string) $settings['currency'] ) ? $settings['currency'] : '$';
  $id       = sanitize_html_class( $id );

  $input = static function ( $n, $label ) use ( $id ) {
    ?>
    <div class="roughest-field">
      <label for="val-<?php echo esc_attr( $n . '-' . $id ); ?>"><?php echo esc_html( $label ); ?></label>
      <input id="val-<?php echo esc_attr( $n . '-' . $id ); ?>" class="roughest-inputs" type="number" min="0" step="any" inputmode="decimal" />
    </div>
    <?php
  };

  ob_start();
  ?>
  <form class="roughest-form" action="" data-roughest-id="<?php echo esc_attr( $id ); ?>">
    <?php if ( 'sqft' === $type ) : ?>
      <div class="roughest-fields">
        <?php $input( 1, $settings['val_1'] ); ?>
        <?php $input( 2, $settings['val_2'] ); ?>
      </div>
    <?php else : ?>
      <?php $input( 1, $settings['val_1'] ); ?>
    <?php endif; ?>

    <p class="roughest-output" aria-live="polite"><?php echo esc_html( $settings['output_title'] ); ?> <strong id="range-<?php echo esc_attr( $id ); ?>"></strong></p>

    <input
      id="calculate-<?php echo esc_attr( $id ); ?>"
      data-widget-id="<?php echo esc_attr( $id ); ?>"
      type="submit"
      value="<?php esc_attr_e( 'Calculate', 'roughest-instant-estimate-calculator' ); ?>"
    />

    <div class="roughest-notes" aria-live="polite">
      <p id="validation-<?php echo esc_attr( $id ); ?>" class="roughest-display-none roughest-warning-text"><?php echo esc_html( $settings['error_message'] ); ?></p>
      <p id="disclaimer-<?php echo esc_attr( $id ); ?>" class="roughest-display-none"><?php echo esc_html( $settings['disclaimer'] ); ?></p>
    </div>

    <div class="roughest-hidden-inputs" hidden>
      <input class="roughest-unique-<?php echo esc_attr( $type ); ?>" type="hidden" value="<?php echo esc_attr( $id ); ?>" />
      <input id="mult-<?php echo esc_attr( $id ); ?>" type="hidden" value="<?php echo esc_attr( (float) $settings['multiplier'] ); ?>" />
      <input id="range-low-<?php echo esc_attr( $id ); ?>" type="hidden" value="<?php echo esc_attr( (float) $settings['range_low'] ); ?>" />
      <input id="range-high-<?php echo esc_attr( $id ); ?>" type="hidden" value="<?php echo esc_attr( (float) $settings['range_high'] ); ?>" />
      <input id="currency-<?php echo esc_attr( $id ); ?>" type="hidden" value="<?php echo esc_attr( $currency ); ?>" />
    </div>
  </form>
  <?php
  return ob_get_clean();
}
