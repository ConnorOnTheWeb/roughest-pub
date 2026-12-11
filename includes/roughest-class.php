<?php
/* RoughEst - Instant Estimate Calculator / Built By ConnorOnTheWeb */

if ( ! defined( 'ABSPATH' ) ) {
  exit;
}

/**
 * Shared logic for the classic RoughEst widgets.
 * Subclasses set $type and the labels that differ between calculators.
 */
abstract class RoughEst_Widget_Base extends WP_Widget {

  /**
   * Calculator type: 'sqft' or 'run'.
   *
   * @var string
   */
  protected $type = 'sqft';

  /**
   * Admin form labels that differ between calculators.
   *
   * @return array{val_1: string, multiplier: string}
   */
  abstract protected function labels();

  /**
   * Saved instance merged over the defaults, so older or partial instances
   * never trigger "undefined index" notices.
   *
   * @param array $instance Saved settings.
   * @return array
   */
  protected function settings( $instance ) {
    return wp_parse_args( (array) $instance, roughest_calculator_defaults( $this->type ) );
  }

  public function widget( $args, $instance ) {
    $settings = $this->settings( $instance );

    roughest_enqueue_frontend_assets();

    echo $args['before_widget']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- theme-supplied wrapper markup.

    if ( ! empty( $settings['title'] ) ) {
      $title = apply_filters( 'widget_title', $settings['title'], $instance, $this->id_base );
      echo $args['before_title'] . esc_html( $title ) . $args['after_title']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- theme-supplied wrapper markup.
    }

    if ( ! empty( $settings['description'] ) ) {
      echo '<p>' . esc_html( $settings['description'] ) . '</p>';
    }

    echo '<div class="roughest-widget-container">';
    echo roughest_calculator_form( $this->type, $this->id, $settings ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in roughest_calculator_form().
    echo '</div>';

    echo $args['after_widget']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- theme-supplied wrapper markup.
  }

  /**
   * Output a text input or textarea row for the admin form.
   *
   * @param string $key      Setting key.
   * @param string $label    Field label.
   * @param string $value    Current value.
   * @param string $type     'text', 'number' or 'textarea'.
   */
  protected function field( $key, $label, $value, $type = 'text' ) {
    $id   = $this->get_field_id( $key );
    $name = $this->get_field_name( $key );
    ?>
    <p>
      <label for="<?php echo esc_attr( $id ); ?>"><?php echo esc_html( $label ); ?></label>
      <?php if ( 'textarea' === $type ) : ?>
        <textarea class="widefat" id="<?php echo esc_attr( $id ); ?>" name="<?php echo esc_attr( $name ); ?>"><?php echo esc_textarea( $value ); ?></textarea>
      <?php elseif ( 'number' === $type ) : ?>
        <input class="widefat" id="<?php echo esc_attr( $id ); ?>" name="<?php echo esc_attr( $name ); ?>" type="number" min="0" step="any" value="<?php echo esc_attr( $value ); ?>">
      <?php else : ?>
        <input class="widefat" id="<?php echo esc_attr( $id ); ?>" name="<?php echo esc_attr( $name ); ?>" type="text" value="<?php echo esc_attr( $value ); ?>">
      <?php endif; ?>
    </p>
    <?php
  }

  /**
   * Output a range select row for the admin form.
   *
   * @param string   $key     Setting key.
   * @param string   $label   Field label.
   * @param string   $value   Current value.
   * @param string[] $options Allowed values.
   */
  protected function range_select( $key, $label, $value, $options ) {
    $id = $this->get_field_id( $key );
    ?>
    <p>
      <label for="<?php echo esc_attr( $id ); ?>"><?php echo esc_html( $label ); ?></label>
      <select class="widefat" id="<?php echo esc_attr( $id ); ?>" name="<?php echo esc_attr( $this->get_field_name( $key ) ); ?>">
        <?php foreach ( $options as $option ) : ?>
          <option value="<?php echo esc_attr( $option ); ?>" <?php selected( (float) $value, (float) $option ); ?>>
            <?php echo esc_html( round( (float) $option * 100 ) . '%' ); ?>
          </option>
        <?php endforeach; ?>
      </select>
    </p>
    <?php
  }

  public function form( $instance ) {
    $s       = $this->settings( $instance );
    $labels  = $this->labels();
    $ranges  = roughest_range_options();

    $this->field( 'title', __( 'Title:', 'roughest-instant-estimate-calculator' ), $s['title'] );
    $this->field( 'description', __( 'Description:', 'roughest-instant-estimate-calculator' ), $s['description'], 'textarea' );
    $this->field( 'val_1', $labels['val_1'], $s['val_1'] );
    if ( 'sqft' === $this->type ) {
      $this->field( 'val_2', __( 'Second Value Label:', 'roughest-instant-estimate-calculator' ), $s['val_2'] );
    }
    $this->field( 'output_title', __( 'Output Title:', 'roughest-instant-estimate-calculator' ), $s['output_title'] );
    $this->field( 'currency', __( 'Currency Symbol:', 'roughest-instant-estimate-calculator' ), $s['currency'] );
    $this->field( 'multiplier', $labels['multiplier'], $s['multiplier'], 'number' );
    $this->range_select( 'range_low', __( 'Low Range:', 'roughest-instant-estimate-calculator' ), $s['range_low'], $ranges['low'] );
    $this->range_select( 'range_high', __( 'High Range:', 'roughest-instant-estimate-calculator' ), $s['range_high'], $ranges['high'] );
    $this->field( 'error_message', __( 'Error Message:', 'roughest-instant-estimate-calculator' ), $s['error_message'] );
    $this->field( 'disclaimer', __( 'Disclaimer:', 'roughest-instant-estimate-calculator' ), $s['disclaimer'], 'textarea' );

    return '';
  }

  public function update( $new_instance, $old_instance ) {
    $ranges   = roughest_range_options();
    $defaults = roughest_calculator_defaults( $this->type );
    $text     = array( 'title', 'description', 'val_1', 'output_title', 'error_message', 'disclaimer', 'currency' );

    if ( 'sqft' === $this->type ) {
      $text[] = 'val_2';
    }

    $instance = array();

    foreach ( $text as $key ) {
      $instance[ $key ] = isset( $new_instance[ $key ] ) ? sanitize_text_field( $new_instance[ $key ] ) : '';
    }

    if ( '' === $instance['currency'] ) {
      $instance['currency'] = '$';
    }

    // Allow decimal costs (e.g. 12.50); never negative.
    $instance['multiplier'] = isset( $new_instance['multiplier'] ) ? max( 0, (float) $new_instance['multiplier'] ) : $defaults['multiplier'];

    $low  = isset( $new_instance['range_low'] ) ? (string) $new_instance['range_low'] : '';
    $high = isset( $new_instance['range_high'] ) ? (string) $new_instance['range_high'] : '';

    $instance['range_low']  = in_array( $low, $ranges['low'], true ) ? $low : $defaults['range_low'];
    $instance['range_high'] = in_array( $high, $ranges['high'], true ) ? $high : $defaults['range_high'];

    return $instance;
  }
}


class RoughEst_Sqft_Widget extends RoughEst_Widget_Base {

  protected $type = 'sqft';

  public function __construct() {
    parent::__construct(
      'roughest_widget_sqft',
      esc_html__( 'RoughEst Sqft Calc', 'roughest-instant-estimate-calculator' ),
      array(
        'description'           => esc_html__( 'Calculate a price range based on square footage. Tip: A block version is available — search "RoughEst" in the block inserter.', 'roughest-instant-estimate-calculator' ),
        'show_instance_in_rest' => true,
      )
    );
  }

  protected function labels() {
    return array(
      'val_1'      => __( 'First Value Label:', 'roughest-instant-estimate-calculator' ),
      'multiplier' => __( 'Cost Per Square Foot:', 'roughest-instant-estimate-calculator' ),
    );
  }
}


class RoughEst_Run_Widget extends RoughEst_Widget_Base {

  protected $type = 'run';

  public function __construct() {
    parent::__construct(
      'roughest_widget_run',
      esc_html__( 'RoughEst Run Calc', 'roughest-instant-estimate-calculator' ),
      array(
        'description'           => esc_html__( 'Calculate a price range based on a single value. Tip: A block version is available — search "RoughEst" in the block inserter.', 'roughest-instant-estimate-calculator' ),
        'show_instance_in_rest' => true,
      )
    );
  }

  protected function labels() {
    return array(
      'val_1'      => __( 'Input Label:', 'roughest-instant-estimate-calculator' ),
      'multiplier' => __( 'Cost Per Running Foot:', 'roughest-instant-estimate-calculator' ),
    );
  }
}
