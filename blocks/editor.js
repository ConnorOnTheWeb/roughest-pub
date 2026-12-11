/* RoughEst - Instant Estimate Calculator / Built By ConnorOnTheWeb
 * Block editor registration. No build step required: uses the wp.* globals.
 * Block metadata (title, attributes, styles) lives in each block's block.json
 * and is passed to the editor by the server.
 */
(function (wp) {
  var registerBlockType = wp.blocks.registerBlockType;
  var InspectorControls = wp.blockEditor.InspectorControls;
  var useBlockProps     = wp.blockEditor.useBlockProps;
  var PanelBody         = wp.components.PanelBody;
  var TextControl       = wp.components.TextControl;
  var TextareaControl   = wp.components.TextareaControl;
  var SelectControl     = wp.components.SelectControl;
  var el                = wp.element.createElement;
  var useState          = wp.element.useState;
  var Fragment          = wp.element.Fragment;
  var __                = wp.i18n.__;

  var TEXT_DOMAIN = 'roughest-instant-estimate-calculator';

  // Keep in sync with roughest_range_options() in includes/roughest-markup.php
  var rangeLowOptions = ['0.2', '0.3', '0.4', '0.5', '0.6', '0.7', '0.8', '0.9'].map(toOption);
  var rangeHighOptions = ['1.1', '1.2', '1.3', '1.4', '1.5', '1.6', '1.7', '1.8', '1.9'].map(toOption);

  function toOption(v) {
    return { label: Math.round(parseFloat(v) * 100) + '%', value: v };
  }

  function fmt(n) {
    return n.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ',');
  }

  // Props for wp.components controls that avoid deprecation warnings on newer WP.
  var controlDefaults = { __nextHasNoMarginBottom: true, __next40pxDefaultSize: true };

  function control(Component, props) {
    return el(Component, Object.assign({}, controlDefaults, props));
  }

  /**
   * Build an edit component.
   *
   * @param {Object} config
   * @param {number} config.fields         Number of inputs (1 or 2).
   * @param {string} config.multiplierLabel Label for the cost field.
   * @param {string} config.val1Label       Label for the first value label field.
   */
  function makeEdit(config) {
    return function Edit(props) {
      var attrs   = props.attributes;
      var setAttr = props.setAttributes;

      var _v1   = useState('');    var val1    = _v1[0];   var setVal1    = _v1[1];
      var _v2   = useState('');    var val2    = _v2[0];   var setVal2    = _v2[1];
      var _calc = useState(false); var hasCalc = _calc[0]; var setHasCalc = _calc[1];

      var blockProps = useBlockProps({ className: 'roughest-widget-container' });

      // Compute range inline so any attr change (currency, multiplier, ranges) updates it live
      var v1Num   = parseFloat(val1);
      var v2Num   = config.fields === 2 ? parseFloat(val2) : 1;
      var isValid = v1Num > 0 && v2Num > 0;
      var rangeStr = '';
      if (hasCalc && isValid) {
        var totalCost = v1Num * v2Num * parseFloat(attrs.multiplier);
        var low  = Math.round(totalCost * parseFloat(attrs.range_low));
        var high = Math.round(totalCost * parseFloat(attrs.range_high));
        var cur  = attrs.currency || '$';
        rangeStr = cur + fmt(low) + ' - ' + cur + fmt(high);
      }

      function textSetting(label, key, Component) {
        return control(Component || TextControl, {
          label: label,
          value: attrs[key],
          onChange: function (v) { var o = {}; o[key] = v; setAttr(o); },
        });
      }

      function valueInput(label, value, setValue) {
        return el('div', { className: 'roughest-field' },
          el('label', {}, label),
          el('input', {
            type: 'number', min: 0, step: 'any', className: 'roughest-inputs',
            value: value, onChange: function (e) { setValue(e.target.value); },
          })
        );
      }

      var inputs = config.fields === 2
        ? el('div', { className: 'roughest-fields' },
            valueInput(attrs.val_1, val1, setVal1),
            valueInput(attrs.val_2, val2, setVal2)
          )
        : valueInput(attrs.val_1, val1, setVal1);

      return el(Fragment, {},

        el(InspectorControls, {},
          el(PanelBody, { title: __('Calculator Settings', TEXT_DOMAIN), initialOpen: true },
            textSetting(__('Title', TEXT_DOMAIN), 'title'),
            textSetting(__('Description', TEXT_DOMAIN), 'description', TextareaControl),
            textSetting(config.val1Label, 'val_1'),
            config.fields === 2 ? textSetting(__('Second Value Label (e.g. Width)', TEXT_DOMAIN), 'val_2') : null,
            textSetting(__('Output Label', TEXT_DOMAIN), 'output_title'),
            textSetting(__('Currency Symbol', TEXT_DOMAIN), 'currency'),
            control(TextControl, {
              label: config.multiplierLabel,
              value: String(attrs.multiplier),
              type: 'number',
              min: 0,
              step: 'any',
              onChange: function (v) { setAttr({ multiplier: Math.max(0, parseFloat(v) || 0) }); },
            }),
            control(SelectControl, {
              label: __('Low Range %', TEXT_DOMAIN),
              value: attrs.range_low,
              options: rangeLowOptions,
              onChange: function (v) { setAttr({ range_low: v }); },
            }),
            control(SelectControl, {
              label: __('High Range %', TEXT_DOMAIN),
              value: attrs.range_high,
              options: rangeHighOptions,
              onChange: function (v) { setAttr({ range_high: v }); },
            }),
            textSetting(__('Error Message', TEXT_DOMAIN), 'error_message'),
            textSetting(__('Disclaimer', TEXT_DOMAIN), 'disclaimer', TextareaControl)
          )
        ),

        el('div', blockProps,
          attrs.title       ? el('h3', {}, attrs.title)       : null,
          attrs.description ? el('p',  {}, attrs.description) : null,
          el('form', { className: 'roughest-form', onSubmit: function (e) { e.preventDefault(); setHasCalc(true); } },
            inputs,
            el('p', { className: 'roughest-output' }, attrs.output_title, ' ', el('strong', {}, rangeStr)),
            el('input', { type: 'submit', value: __('Calculate', TEXT_DOMAIN) }),
            el('div', { className: 'roughest-notes' },
              hasCalc && !isValid ? el('p', { className: 'roughest-warning-text' }, attrs.error_message) : null,
              hasCalc && isValid  ? el('p', {}, attrs.disclaimer) : null
            )
          )
        )
      );
    };
  }

  // Dynamic blocks: the frontend markup is rendered by PHP.
  function save() { return null; }

  registerBlockType('roughest/sqft-calculator', {
    apiVersion: 3,
    edit: makeEdit({
      fields: 2,
      val1Label: __('First Value Label (e.g. Length)', TEXT_DOMAIN),
      multiplierLabel: __('Cost Per Square Foot (number)', TEXT_DOMAIN),
    }),
    save: save,
  });

  registerBlockType('roughest/run-calculator', {
    apiVersion: 3,
    edit: makeEdit({
      fields: 1,
      val1Label: __('Input Label (e.g. Length)', TEXT_DOMAIN),
      multiplierLabel: __('Cost Per Run (number)', TEXT_DOMAIN),
    }),
    save: save,
  });

})(window.wp);
