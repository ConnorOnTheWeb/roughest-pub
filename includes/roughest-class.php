<?php
/* RoughEst - Instant Estimate Calculator / Built By ConnorOnTheWeb */

if ( ! defined( 'ABSPATH' ) ) {
  exit;
}

class RoughEst_Sqft_Widget extends WP_Widget {

    function __construct() {
      parent::__construct(
        'roughest_widget_sqft',
        esc_html__( 'RoughEst Sqft Calc', 'roughest' ),
        array( 'description' => esc_html__( 'Calculate a price range based on square footage. Tip: A Gutenberg block version is now available — search "RoughEst" in the block inserter.', 'roughest' ) )
      );
    }

    public function widget( $args, $instance ) {
      echo $args['before_widget'];

      if ( ! empty( $instance['title'] ) ) {
        echo $args['before_title'] . apply_filters( 'widget_title', $instance['title'] ) . $args['after_title'];
      }

      if ( ! empty( $instance['description'] ) ) {
        echo '<p>' . esc_html( $instance['description'] ) . '</p>';
      }

      $currency  = ! empty( $instance['currency'] ) ? $instance['currency'] : '$';
      $widget_id = esc_attr( $this->id );
      ?>
      <div class="roughest-widget-container">
        <form action="" onsubmit="return false;">
          <div class="roughest-fields">
            <div class="roughest-field">
              <label for="val-1-<?php echo $widget_id; ?>"><?php echo esc_html( $instance['val_1'] ); ?></label>
              <input id="val-1-<?php echo $widget_id; ?>" class="roughest-inputs" type="number" />
            </div>
            <div class="roughest-field">
              <label for="val-2-<?php echo $widget_id; ?>"><?php echo esc_html( $instance['val_2'] ); ?></label>
              <input id="val-2-<?php echo $widget_id; ?>" class="roughest-inputs" type="number" />
            </div>
          </div>

          <p><?php echo esc_html( $instance['output_title'] ); ?> <strong id="range-<?php echo $widget_id; ?>"></strong></p>

          <input id="calculate-<?php echo $widget_id; ?>" data-widget-id="<?php echo $widget_id; ?>" type="button" value="<?php esc_attr_e( 'Calculate', 'roughest' ); ?>" />

          <div class="roughest-notes">
            <p id="validation-<?php echo $widget_id; ?>" class="roughest-display-none roughest-warning-text"><?php echo esc_html( $instance['error_message'] ); ?></p>
            <p id="disclaimer-<?php echo $widget_id; ?>" class="roughest-display-none"><?php echo esc_html( $instance['disclaimer'] ); ?></p>
          </div>

          <div class="roughest-hidden-inputs">
            <input class="roughest-unique-sqft" type="text" value="<?php echo $widget_id; ?>" />
            <input id="mult-<?php echo $widget_id; ?>" type="number" value="<?php echo esc_attr( $instance['multiplier'] ); ?>" />
            <input id="range-low-<?php echo $widget_id; ?>" type="number" value="<?php echo esc_attr( $instance['range_low'] ); ?>" />
            <input id="range-high-<?php echo $widget_id; ?>" type="number" value="<?php echo esc_attr( $instance['range_high'] ); ?>" />
            <input id="currency-<?php echo $widget_id; ?>" type="text" value="<?php echo esc_attr( $currency ); ?>" />
          </div>

        </form>
      </div>
      <?php
      echo $args['after_widget'];
    }

    public function form( $instance ) {
      $title = ! empty( $instance['title'] ) ? $instance['title'] : esc_html__( 'Rough Estimate', 'roughest' );

      $description = ! empty( $instance['description'] ) ? $instance['description'] : esc_html__( 'Type in some numbers to get a rough estimate', 'roughest' );

      $val_1 = ! empty( $instance['val_1'] ) ? $instance['val_1'] : esc_html__( 'Length', 'roughest' );

      $val_2 = ! empty( $instance['val_2'] ) ? $instance['val_2'] : esc_html__( 'Width', 'roughest' );

      $output_title = ! empty( $instance['output_title'] ) ? $instance['output_title'] : esc_html__( 'Price Range:', 'roughest' ); 

      $multiplier = ! empty( $instance['multiplier'] ) ? $instance['multiplier'] : esc_html__( 70, 'roughest' );

      $range_low = ! empty( $instance['range_low'] ) ? $instance['range_low'] : esc_html__( 0.6, 'roughest' );

      $range_high = ! empty( $instance['range_high'] ) ? $instance['range_high'] : esc_html__( 1.2, 'roughest' );

      $error_message = ! empty( $instance['error_message'] ) ? $instance['error_message'] : esc_html__( 'Please add two values', 'roughest' );

      $disclaimer = ! empty( $instance['disclaimer'] ) ? $instance['disclaimer'] : esc_html__( '*This is an auto-generated price range for your convenience. Please contact us for a precise quote', 'roughest' );

      $currency = ! empty( $instance['currency'] ) ? $instance['currency'] : '$';
  
      ?>
      
      
      
      <!-- Title -->
      <p>
        <label for="<?php echo esc_attr( $this->get_field_id( 'title' ) ); ?>">
          <?php esc_attr_e( 'Title:', 'roughest' ); ?>
        </label> 

        <input 
          class="widefat" 
          id="<?php echo esc_attr( $this->get_field_id( 'title' ) ); ?>" 
          name="<?php echo esc_attr( $this->get_field_name( 'title' ) ); ?>" 
          type="text" 
          value="<?php echo esc_attr( $title ); ?>">
      </p>

      <!-- Description -->
      <p>
        <label for="<?php echo esc_attr( $this->get_field_id( 'description' ) ); ?>">
          <?php esc_attr_e( 'Description:', 'roughest' ); ?>
        </label> 

        <textarea 
          class="widefat" 
          id="<?php echo esc_attr( $this->get_field_id( 'description' ) ); ?>" 
          name="<?php echo esc_attr( $this->get_field_name( 'description' ) ); ?>" 
          type="text" 
          value=""><?php echo esc_attr( $description ); ?></textarea>
      </p>

      <!-- Value 1 Label -->
      <p>
        <label for="<?php echo esc_attr( $this->get_field_id( 'val_1' ) ); ?>">
          <?php esc_attr_e( 'First Value Label:', 'roughest' ); ?>
        </label> 

        <input 
          class="widefat" 
          id="<?php echo esc_attr( $this->get_field_id( 'val_1' ) ); ?>" 
          name="<?php echo esc_attr( $this->get_field_name( 'val_1' ) ); ?>" 
          type="text" 
          value="<?php echo esc_attr( $val_1 ); ?>">
      </p>

      <!-- Value 2 Label -->
      <p>
        <label for="<?php echo esc_attr( $this->get_field_id( 'val_2' ) ); ?>">
          <?php esc_attr_e( 'Second Value Label:', 'roughest' ); ?>
        </label> 

        <input 
          class="widefat" 
          id="<?php echo esc_attr( $this->get_field_id( 'val_2' ) ); ?>" 
          name="<?php echo esc_attr( $this->get_field_name( 'val_2' ) ); ?>" 
          type="text" 
          value="<?php echo esc_attr( $val_2 ); ?>">
      </p>

      <!-- Output Title -->
      <p>
        <label for="<?php echo esc_attr( $this->get_field_id( 'output_title' ) ); ?>">
          <?php esc_attr_e( 'Output Title:', 'roughest' ); ?>
        </label> 

        <input 
          class="widefat" 
          id="<?php echo esc_attr( $this->get_field_id( 'output_title' ) ); ?>" 
          name="<?php echo esc_attr( $this->get_field_name( 'output_title' ) ); ?>" 
          type="text" 
          value="<?php echo esc_attr( $output_title ); ?>">
      </p>

      <!-- Currency Symbol -->
      <p>
        <label for="<?php echo esc_attr( $this->get_field_id( 'currency' ) ); ?>">
          <?php esc_attr_e( 'Currency Symbol:', 'roughest' ); ?>
        </label>

        <input
          class="widefat"
          id="<?php echo esc_attr( $this->get_field_id( 'currency' ) ); ?>"
          name="<?php echo esc_attr( $this->get_field_name( 'currency' ) ); ?>"
          type="text"
          placeholder="$"
          value="<?php echo esc_attr( $currency ); ?>">
      </p>

      <!-- Multiplier -->
      <p>
        <label for="<?php echo esc_attr( $this->get_field_id( 'multiplier' ) ); ?>">
          <?php esc_attr_e( 'Cost Per Square Foot:', 'roughest' ); ?>
        </label> 

        <input 
          class="widefat" 
          id="<?php echo esc_attr( $this->get_field_id( 'multiplier' ) ); ?>" 
          name="<?php echo esc_attr( $this->get_field_name( 'multiplier' ) ); ?>" 
          type="number" 
          value="<?php echo esc_attr( $multiplier ); ?>">
      </p>

      <!-- Range Low -->
      <p>
        <label for="<?php echo esc_attr( $this->get_field_id( 'range_low' ) ); ?>">
          <?php esc_attr_e( 'Low Range:', 'roughest' ); ?>
        </label> 

        <select 
          class="widefat" 
          id="<?php echo esc_attr( $this->get_field_id( 'range_low' ) ); ?>" 
          name="<?php echo esc_attr( $this->get_field_name( 'range_low' ) ); ?>">
          <option value="0.9" <?php echo ($range_low == 0.9) ? 'selected' : ''; ?>>
            90%
          </option>
          <option value="0.8" <?php echo ($range_low == 0.8) ? 'selected' : ''; ?>>
            80%
          </option>
          <option value="0.7" <?php echo ($range_low == 0.7) ? 'selected' : ''; ?>>
            70%
          </option>
          <option value="0.6" <?php echo ($range_low == 0.6) ? 'selected' : ''; ?>>
            60%
          </option>
          <option value="0.5" <?php echo ($range_low == 0.5) ? 'selected' : ''; ?>>
            50%
          </option>
          <option value="0.4" <?php echo ($range_low == 0.4) ? 'selected' : ''; ?>>
            40%
          </option>
          <option value="0.3" <?php echo ($range_low == 0.3) ? 'selected' : ''; ?>>
            30%
          </option>
          <option value="0.2" <?php echo ($range_low == 0.2) ? 'selected' : ''; ?>>
            20%
          </option>
        </select>
      </p>

      <!-- Range High -->
      <p>
        <label for="<?php echo esc_attr( $this->get_field_id( 'range_high' ) ); ?>">
          <?php esc_attr_e( 'High Range:', 'roughest' ); ?>
        </label> 

        <select 
          class="widefat" 
          id="<?php echo esc_attr( $this->get_field_id( 'range_high' ) ); ?>" 
          name="<?php echo esc_attr( $this->get_field_name( 'range_high' ) ); ?>">
          <option value="1.1" <?php echo ($range_high == 1.1) ? 'selected' : ''; ?>>
            110%
          </option>
          <option value="1.2" <?php echo ($range_high == 1.2) ? 'selected' : ''; ?>>
            120%
          </option>
          <option value="1.3" <?php echo ($range_high == 1.3) ? 'selected' : ''; ?>>
            130%
          </option>
          <option value="1.4" <?php echo ($range_high == 1.4) ? 'selected' : ''; ?>>
            140%
          </option>
          <option value="1.5" <?php echo ($range_high == 1.5) ? 'selected' : ''; ?>>
            150%
          </option>
          <option value="1.6" <?php echo ($range_high == 1.6) ? 'selected' : ''; ?>>
            160%
          </option>
          <option value="1.7" <?php echo ($range_high == 1.7) ? 'selected' : ''; ?>>
            170%
          </option>
          <option value="1.8" <?php echo ($range_high == 1.8) ? 'selected' : ''; ?>>
            180%
          </option>
          <option value="1.9" <?php echo ($range_high == 1.9) ? 'selected' : ''; ?>>
            190%
          </option>
        </select>
      </p>

      <!-- Error Message -->
      <p>
        <label for="<?php echo esc_attr( $this->get_field_id( 'error_message' ) ); ?>">
          <?php esc_attr_e( 'Error Message:', 'roughest' ); ?>
        </label> 

        <input 
          class="widefat" 
          id="<?php echo esc_attr( $this->get_field_id( 'error_message' ) ); ?>" 
          name="<?php echo esc_attr( $this->get_field_name( 'error_message' ) ); ?>" 
          type="text" 
          value="<?php echo esc_attr( $error_message ); ?>">
      </p>

      <!-- Disclaimer -->
      <p>
        <label for="<?php echo esc_attr( $this->get_field_id( 'disclaimer' ) ); ?>">
          <?php esc_attr_e( 'Disclaimer:', 'roughest' ); ?>
        </label> 

        <textarea 
          class="widefat" 
          id="<?php echo esc_attr( $this->get_field_id( 'disclaimer' ) ); ?>" 
          name="<?php echo esc_attr( $this->get_field_name( 'disclaimer' ) ); ?>" 
          type="text" 
          value=""><?php echo esc_attr( $disclaimer ); ?></textarea>
      </p>


      <?php 
    }
  
    public function update( $new_instance, $old_instance ) {
      $allowed_range_low  = array( '0.2', '0.3', '0.4', '0.5', '0.6', '0.7', '0.8', '0.9' );
      $allowed_range_high = array( '1.1', '1.2', '1.3', '1.4', '1.5', '1.6', '1.7', '1.8', '1.9' );

      $instance = array();

      $instance['title']         = sanitize_text_field( $new_instance['title'] );
      $instance['description']   = sanitize_text_field( $new_instance['description'] );
      $instance['val_1']         = sanitize_text_field( $new_instance['val_1'] );
      $instance['val_2']         = sanitize_text_field( $new_instance['val_2'] );
      $instance['output_title']  = sanitize_text_field( $new_instance['output_title'] );
      $instance['multiplier']    = absint( $new_instance['multiplier'] );
      $instance['range_low']     = in_array( $new_instance['range_low'], $allowed_range_low, true ) ? $new_instance['range_low'] : '0.6';
      $instance['range_high']    = in_array( $new_instance['range_high'], $allowed_range_high, true ) ? $new_instance['range_high'] : '1.2';
      $instance['error_message'] = sanitize_text_field( $new_instance['error_message'] );
      $instance['disclaimer']    = sanitize_text_field( $new_instance['disclaimer'] );
      $instance['currency']      = sanitize_text_field( $new_instance['currency'] ?? '$' );

      return $instance;
    }
  
  }


class RoughEst_Run_Widget extends WP_Widget {

  function __construct() {
    parent::__construct(
      'roughest_widget_run',
      esc_html__( 'RoughEst Run Calc', 'roughest' ),
      array( 'description' => esc_html__( 'Calculate a price range based on a single value. Tip: A Gutenberg block version is now available — search "RoughEst" in the block inserter.', 'roughest' ) )
    );
  }

  public function widget( $args, $instance ) {
    echo $args['before_widget'];

    if ( ! empty( $instance['title'] ) ) {
      echo $args['before_title'] . apply_filters( 'widget_title', $instance['title'] ) . $args['after_title'];
    }

    if ( ! empty( $instance['description'] ) ) {
      echo '<p>' . esc_html( $instance['description'] ) . '</p>';
    }

    $currency  = ! empty( $instance['currency'] ) ? $instance['currency'] : '$';
    $widget_id = esc_attr( $this->id );
    ?>
    <div class="roughest-widget-container">
      <form action="" onsubmit="return false;">
        <div class="roughest-field">
          <label for="val-1-<?php echo $widget_id; ?>"><?php echo esc_html( $instance['val_1'] ); ?></label>
          <input id="val-1-<?php echo $widget_id; ?>" class="roughest-inputs" type="number" />
        </div>

        <p><?php echo esc_html( $instance['output_title'] ); ?> <strong id="range-<?php echo $widget_id; ?>"></strong></p>

        <input id="calculate-<?php echo $widget_id; ?>" data-widget-id="<?php echo $widget_id; ?>" type="button" value="<?php esc_attr_e( 'Calculate', 'roughest' ); ?>" />

        <div class="roughest-notes">
          <p id="validation-<?php echo $widget_id; ?>" class="roughest-display-none roughest-warning-text"><?php echo esc_html( $instance['error_message'] ); ?></p>
          <p id="disclaimer-<?php echo $widget_id; ?>" class="roughest-display-none"><?php echo esc_html( $instance['disclaimer'] ); ?></p>
        </div>

        <div class="roughest-hidden-inputs">
          <input class="roughest-unique-run" type="text" value="<?php echo $widget_id; ?>" />
          <input id="mult-<?php echo $widget_id; ?>" type="number" value="<?php echo esc_attr( $instance['multiplier'] ); ?>" />
          <input id="range-low-<?php echo $widget_id; ?>" type="number" value="<?php echo esc_attr( $instance['range_low'] ); ?>" />
          <input id="range-high-<?php echo $widget_id; ?>" type="number" value="<?php echo esc_attr( $instance['range_high'] ); ?>" />
          <input id="currency-<?php echo $widget_id; ?>" type="text" value="<?php echo esc_attr( $currency ); ?>" />
        </div>

      </form>
    </div>
    <?php

    echo $args['after_widget'];
  }

  public function form( $instance ) {

    $title = ! empty( $instance['title'] ) ? $instance['title'] : esc_html__( 'Rough Estimate', 'roughest' );

    $description = ! empty( $instance['description'] ) ? $instance['description'] : esc_html__( 'Type in a number to get a rough estimate', 'roughest' );

    $val_1 = ! empty( $instance['val_1'] ) ? $instance['val_1'] : esc_html__( 'Length', 'roughest' );

    $output_title = ! empty( $instance['output_title'] ) ? $instance['output_title'] : esc_html__( 'Price Range:', 'roughest' ); 

    $multiplier = ! empty( $instance['multiplier'] ) ? $instance['multiplier'] : esc_html__( 70, 'roughest' );

    $range_low = ! empty( $instance['range_low'] ) ? $instance['range_low'] : esc_html__( 0.6, 'roughest' );

    $range_high = ! empty( $instance['range_high'] ) ? $instance['range_high'] : esc_html__( 1.2, 'roughest' );

    $error_message = ! empty( $instance['error_message'] ) ? $instance['error_message'] : esc_html__( 'Please add a value', 'roughest' );

    $disclaimer = ! empty( $instance['disclaimer'] ) ? $instance['disclaimer'] : esc_html__( '*This is an auto-generated price range for your convenience. Please contact us for a precise quote', 'roughest' );

    $currency = ! empty( $instance['currency'] ) ? $instance['currency'] : '$';

    ?>
    
    
    <!-- Title -->
    <p>
      <label for="<?php echo esc_attr( $this->get_field_id( 'title' ) ); ?>">
        <?php esc_attr_e( 'Title:', 'roughest' ); ?>
      </label> 

      <input 
        class="widefat" 
        id="<?php echo esc_attr( $this->get_field_id( 'title' ) ); ?>" 
        name="<?php echo esc_attr( $this->get_field_name( 'title' ) ); ?>" 
        type="text" 
        value="<?php echo esc_attr( $title ); ?>">
    </p>

    <!-- Description -->
    <p>
      <label for="<?php echo esc_attr( $this->get_field_id( 'description' ) ); ?>">
        <?php esc_attr_e( 'Description:', 'roughest' ); ?>
      </label> 

      <textarea 
        class="widefat" 
        id="<?php echo esc_attr( $this->get_field_id( 'description' ) ); ?>" 
        name="<?php echo esc_attr( $this->get_field_name( 'description' ) ); ?>" 
        type="text" 
        value=""><?php echo esc_attr( $description ); ?></textarea>
    </p>

    <!-- Value 1 Label -->
    <p>
      <label for="<?php echo esc_attr( $this->get_field_id( 'val_1' ) ); ?>">
        <?php esc_attr_e( 'Input Placeholder:', 'roughest' ); ?>
      </label> 

      <input 
        class="widefat" 
        id="<?php echo esc_attr( $this->get_field_id( 'val_1' ) ); ?>" 
        name="<?php echo esc_attr( $this->get_field_name( 'val_1' ) ); ?>" 
        type="text" 
        value="<?php echo esc_attr( $val_1 ); ?>">
    </p>

    <!-- Output Title -->
    <p>
      <label for="<?php echo esc_attr( $this->get_field_id( 'output_title' ) ); ?>">
        <?php esc_attr_e( 'Output Title:', 'roughest' ); ?>
      </label> 

      <input 
        class="widefat" 
        id="<?php echo esc_attr( $this->get_field_id( 'output_title' ) ); ?>" 
        name="<?php echo esc_attr( $this->get_field_name( 'output_title' ) ); ?>" 
        type="text" 
        value="<?php echo esc_attr( $output_title ); ?>">
    </p>

    <!-- Currency Symbol -->
    <p>
      <label for="<?php echo esc_attr( $this->get_field_id( 'currency' ) ); ?>">
        <?php esc_attr_e( 'Currency Symbol:', 'roughest' ); ?>
      </label>

      <input
        class="widefat"
        id="<?php echo esc_attr( $this->get_field_id( 'currency' ) ); ?>"
        name="<?php echo esc_attr( $this->get_field_name( 'currency' ) ); ?>"
        type="text"
        placeholder="$"
        value="<?php echo esc_attr( $currency ); ?>">
    </p>

    <!-- Multiplier -->
    <p>
      <label for="<?php echo esc_attr( $this->get_field_id( 'multiplier' ) ); ?>">
        <?php esc_attr_e( 'Cost Per Running Foot:', 'roughest' ); ?>
      </label> 

      <input 
        class="widefat" 
        id="<?php echo esc_attr( $this->get_field_id( 'multiplier' ) ); ?>" 
        name="<?php echo esc_attr( $this->get_field_name( 'multiplier' ) ); ?>" 
        type="number" 
        value="<?php echo esc_attr( $multiplier ); ?>">
    </p>

    <!-- Range Low -->
    <p>
      <label for="<?php echo esc_attr( $this->get_field_id( 'range_low' ) ); ?>">
        <?php esc_attr_e( 'Low Range:', 'roughest' ); ?>
      </label> 

      <select 
        class="widefat" 
        id="<?php echo esc_attr( $this->get_field_id( 'range_low' ) ); ?>" 
        name="<?php echo esc_attr( $this->get_field_name( 'range_low' ) ); ?>">
        <option value="0.9" <?php echo ($range_low == 0.9) ? 'selected' : ''; ?>>
          90%
        </option>
        <option value="0.8" <?php echo ($range_low == 0.8) ? 'selected' : ''; ?>>
          80%
        </option>
        <option value="0.7" <?php echo ($range_low == 0.7) ? 'selected' : ''; ?>>
          70%
        </option>
        <option value="0.6" <?php echo ($range_low == 0.6) ? 'selected' : ''; ?>>
          60%
        </option>
        <option value="0.5" <?php echo ($range_low == 0.5) ? 'selected' : ''; ?>>
          50%
        </option>
        <option value="0.4" <?php echo ($range_low == 0.4) ? 'selected' : ''; ?>>
          40%
        </option>
        <option value="0.3" <?php echo ($range_low == 0.3) ? 'selected' : ''; ?>>
          30%
        </option>
        <option value="0.2" <?php echo ($range_low == 0.2) ? 'selected' : ''; ?>>
          20%
        </option>
      </select>
    </p>

    <!-- Range High -->
    <p>
      <label for="<?php echo esc_attr( $this->get_field_id( 'range_high' ) ); ?>">
        <?php esc_attr_e( 'High Range:', 'roughest' ); ?>
      </label> 

      <select 
        class="widefat" 
        id="<?php echo esc_attr( $this->get_field_id( 'range_high' ) ); ?>" 
        name="<?php echo esc_attr( $this->get_field_name( 'range_high' ) ); ?>">
        <option value="1.1" <?php echo ($range_high == 1.1) ? 'selected' : ''; ?>>
          110%
        </option>
        <option value="1.2" <?php echo ($range_high == 1.2) ? 'selected' : ''; ?>>
          120%
        </option>
        <option value="1.3" <?php echo ($range_high == 1.3) ? 'selected' : ''; ?>>
          130%
        </option>
        <option value="1.4" <?php echo ($range_high == 1.4) ? 'selected' : ''; ?>>
          140%
        </option>
        <option value="1.5" <?php echo ($range_high == 1.5) ? 'selected' : ''; ?>>
          150%
        </option>
        <option value="1.6" <?php echo ($range_high == 1.6) ? 'selected' : ''; ?>>
          160%
        </option>
        <option value="1.7" <?php echo ($range_high == 1.7) ? 'selected' : ''; ?>>
          170%
        </option>
        <option value="1.8" <?php echo ($range_high == 1.8) ? 'selected' : ''; ?>>
          180%
        </option>
        <option value="1.9" <?php echo ($range_high == 1.9) ? 'selected' : ''; ?>>
          190%
        </option>
      </select>
    </p>

    <!-- Error Message -->
    <p>
      <label for="<?php echo esc_attr( $this->get_field_id( 'error_message' ) ); ?>">
        <?php esc_attr_e( 'Error Message:', 'roughest' ); ?>
      </label> 

      <input 
        class="widefat" 
        id="<?php echo esc_attr( $this->get_field_id( 'error_message' ) ); ?>" 
        name="<?php echo esc_attr( $this->get_field_name( 'error_message' ) ); ?>" 
        type="text" 
        value="<?php echo esc_attr( $error_message ); ?>">
    </p>

    <!-- Disclaimer -->
    <p>
      <label for="<?php echo esc_attr( $this->get_field_id( 'disclaimer' ) ); ?>">
        <?php esc_attr_e( 'Disclaimer:', 'roughest' ); ?>
      </label> 

      <textarea 
        class="widefat" 
        id="<?php echo esc_attr( $this->get_field_id( 'disclaimer' ) ); ?>" 
        name="<?php echo esc_attr( $this->get_field_name( 'disclaimer' ) ); ?>" 
        type="text" 
        value=""><?php echo esc_attr( $disclaimer ); ?></textarea>
    </p>


    <?php 
  }

  public function update( $new_instance, $old_instance ) {
    $allowed_range_low  = array( '0.2', '0.3', '0.4', '0.5', '0.6', '0.7', '0.8', '0.9' );
    $allowed_range_high = array( '1.1', '1.2', '1.3', '1.4', '1.5', '1.6', '1.7', '1.8', '1.9' );

    $instance = array();

    $instance['title']         = sanitize_text_field( $new_instance['title'] );
    $instance['description']   = sanitize_text_field( $new_instance['description'] );
    $instance['val_1']         = sanitize_text_field( $new_instance['val_1'] );
    $instance['output_title']  = sanitize_text_field( $new_instance['output_title'] );
    $instance['multiplier']    = absint( $new_instance['multiplier'] );
    $instance['range_low']     = in_array( $new_instance['range_low'], $allowed_range_low, true ) ? $new_instance['range_low'] : '0.6';
    $instance['range_high']    = in_array( $new_instance['range_high'], $allowed_range_high, true ) ? $new_instance['range_high'] : '1.2';
    $instance['error_message'] = sanitize_text_field( $new_instance['error_message'] );
    $instance['disclaimer']    = sanitize_text_field( $new_instance['disclaimer'] );
    $instance['currency']      = sanitize_text_field( $new_instance['currency'] ?? '$' );

    return $instance;
  }

} // later