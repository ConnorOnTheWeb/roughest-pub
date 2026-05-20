/* RoughEst - Instant Estimate Calculator / Built By ConnorOnTheWeb
 * Gutenberg block editor registration — no build step required.
 * Uses wp.* globals available in the block editor.
 */
(function () {
  var registerBlockType  = wp.blocks.registerBlockType;
  var InspectorControls  = wp.blockEditor.InspectorControls;
  var PanelBody          = wp.components.PanelBody;
  var TextControl        = wp.components.TextControl;
  var TextareaControl    = wp.components.TextareaControl;
  var SelectControl      = wp.components.SelectControl;
  var el                 = wp.element.createElement;
  var useState           = wp.element.useState;
  var Fragment           = wp.element.Fragment;

  var rangeLowOptions = [
    { label: '20%', value: '0.2' },
    { label: '30%', value: '0.3' },
    { label: '40%', value: '0.4' },
    { label: '50%', value: '0.5' },
    { label: '60%', value: '0.6' },
    { label: '70%', value: '0.7' },
    { label: '80%', value: '0.8' },
    { label: '90%', value: '0.9' },
  ];

  var rangeHighOptions = [
    { label: '110%', value: '1.1' },
    { label: '120%', value: '1.2' },
    { label: '130%', value: '1.3' },
    { label: '140%', value: '1.4' },
    { label: '150%', value: '1.5' },
    { label: '160%', value: '1.6' },
    { label: '170%', value: '1.7' },
    { label: '180%', value: '1.8' },
    { label: '190%', value: '1.9' },
  ];

  // ------------------------------------------------------------------
  // RoughEst Sqft Calculator Block
  // ------------------------------------------------------------------
  registerBlockType('roughest/sqft-calculator', {
    title:    'RoughEst Sqft Calculator',
    icon:     'calculator',
    category: 'widgets',
    supports: { html: false },

    attributes: {
      title:         { type: 'string', default: 'Rough Estimate' },
      description:   { type: 'string', default: 'Type in some numbers to get a rough estimate' },
      val_1:         { type: 'string', default: 'Length' },
      val_2:         { type: 'string', default: 'Width' },
      output_title:  { type: 'string', default: 'Price Range:' },
      multiplier:    { type: 'number', default: 70 },
      range_low:     { type: 'string', default: '0.6' },
      range_high:    { type: 'string', default: '1.2' },
      error_message: { type: 'string', default: 'Please add two values' },
      disclaimer:    { type: 'string', default: '*This is an auto-generated price range for your convenience. Please contact us for a precise quote.' },
      currency:      { type: 'string', default: '$' },
    },

    edit: function (props) {
      var attrs   = props.attributes;
      var setAttr = props.setAttributes;

      // Input state
      var _v1   = useState('');    var val1    = _v1[0];    var setVal1    = _v1[1];
      var _v2   = useState('');    var val2    = _v2[0];    var setVal2    = _v2[1];
      var _calc = useState(false); var hasCalc = _calc[0];  var setHasCalc = _calc[1];

      // Compute range inline so any attr change (currency, multiplier, ranges) updates it live
      function fmt(n) { return n.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ','); }
      var v1Num   = parseFloat(val1);
      var v2Num   = parseFloat(val2);
      var isValid = v1Num > 0 && v2Num > 0;
      var rangeStr = '';
      if (hasCalc && isValid) {
        var totalCost = v1Num * v2Num * parseFloat(attrs.multiplier);
        var low  = Math.round(totalCost * parseFloat(attrs.range_low));
        var high = Math.round(totalCost * parseFloat(attrs.range_high));
        var cur  = attrs.currency || '$';
        rangeStr = cur + fmt(low) + ' - ' + cur + fmt(high);
      }
      var showError      = hasCalc && !isValid;
      var showDisclaimer = hasCalc && isValid;

      function handleCalculate() { setHasCalc(true); }

      return el(Fragment, {},

        el(InspectorControls, {},
          el(PanelBody, { title: 'Calculator Settings', initialOpen: true },
            el(TextControl, {
              label: 'Title',
              value: attrs.title,
              onChange: function (v) { setAttr({ title: v }); },
            }),
            el(TextareaControl, {
              label: 'Description',
              value: attrs.description,
              onChange: function (v) { setAttr({ description: v }); },
            }),
            el(TextControl, {
              label: 'First Value Label (e.g. Length)',
              value: attrs.val_1,
              onChange: function (v) { setAttr({ val_1: v }); },
            }),
            el(TextControl, {
              label: 'Second Value Label (e.g. Width)',
              value: attrs.val_2,
              onChange: function (v) { setAttr({ val_2: v }); },
            }),
            el(TextControl, {
              label: 'Output Label',
              value: attrs.output_title,
              onChange: function (v) { setAttr({ output_title: v }); },
            }),
            el(TextControl, {
              label: 'Currency Symbol',
              value: attrs.currency,
              onChange: function (v) { setAttr({ currency: v }); },
            }),
            el(TextControl, {
              label: 'Cost Per Square Foot (number)',
              value: String(attrs.multiplier),
              type: 'number',
              onChange: function (v) { setAttr({ multiplier: parseFloat(v) || 0 }); },
            }),
            el(SelectControl, {
              label: 'Low Range %',
              value: attrs.range_low,
              options: rangeLowOptions,
              onChange: function (v) { setAttr({ range_low: v }); },
            }),
            el(SelectControl, {
              label: 'High Range %',
              value: attrs.range_high,
              options: rangeHighOptions,
              onChange: function (v) { setAttr({ range_high: v }); },
            }),
            el(TextControl, {
              label: 'Error Message',
              value: attrs.error_message,
              onChange: function (v) { setAttr({ error_message: v }); },
            }),
            el(TextareaControl, {
              label: 'Disclaimer',
              value: attrs.disclaimer,
              onChange: function (v) { setAttr({ disclaimer: v }); },
            })
          )
        ),

        el('div', { className: 'roughest-widget-container' },
          attrs.title       ? el('h3', {}, attrs.title)       : null,
          attrs.description ? el('p',  {}, attrs.description) : null,
          el('form', { onSubmit: function (e) { e.preventDefault(); handleCalculate(); } },
            el('div', { className: 'roughest-fields', style: { display: 'grid', gridTemplateColumns: '1fr 1fr', gap: '8px', marginBottom: '1em' } },
              el('div', { className: 'roughest-field' },
                el('label', { style: { display: 'block', marginBottom: '4px' } }, attrs.val_1),
                el('input', {
                  type: 'number', className: 'roughest-inputs',
                  style: { width: '100%', boxSizing: 'border-box', padding: '0.4em 0.6em', minHeight: '2.5em', fontSize: '1em' },
                  value: val1, onChange: function (e) { setVal1(e.target.value); },
                })
              ),
              el('div', { className: 'roughest-field' },
                el('label', { style: { display: 'block', marginBottom: '4px' } }, attrs.val_2),
                el('input', {
                  type: 'number', className: 'roughest-inputs',
                  style: { width: '100%', boxSizing: 'border-box', padding: '0.4em 0.6em', minHeight: '2.5em', fontSize: '1em' },
                  value: val2, onChange: function (e) { setVal2(e.target.value); },
                })
              )
            ),
            el('p', {}, attrs.output_title, ' ', el('strong', {}, rangeStr)),
            el('input', { type: 'button', value: 'Calculate', onClick: handleCalculate,
              style: { marginTop: '8px', cursor: 'pointer', padding: '0.4em 1.2em', minHeight: '2.5em', fontSize: '1em' } }),
            el('div', { className: 'roughest-notes' },
              showError      ? el('p', { className: 'roughest-warning-text' }, attrs.error_message) : null,
              showDisclaimer ? el('p', {}, attrs.disclaimer) : null
            )
          )
        )
      );
    },

    save: function () { return null; }, // Dynamic block — rendered by PHP
  });


  // ------------------------------------------------------------------
  // RoughEst Run Calculator Block
  // ------------------------------------------------------------------
  registerBlockType('roughest/run-calculator', {
    title:    'RoughEst Run Calculator',
    icon:     'calculator',
    category: 'widgets',
    supports: { html: false },

    attributes: {
      title:         { type: 'string', default: 'Rough Estimate' },
      description:   { type: 'string', default: 'Type in a number to get a rough estimate' },
      val_1:         { type: 'string', default: 'Length' },
      output_title:  { type: 'string', default: 'Price Range:' },
      multiplier:    { type: 'number', default: 70 },
      range_low:     { type: 'string', default: '0.6' },
      range_high:    { type: 'string', default: '1.2' },
      error_message: { type: 'string', default: 'Please add a value' },
      disclaimer:    { type: 'string', default: '*This is an auto-generated price range for your convenience. Please contact us for a precise quote.' },
      currency:      { type: 'string', default: '$' },
    },

    edit: function (props) {
      var attrs   = props.attributes;
      var setAttr = props.setAttributes;

      // Input state
      var _v1   = useState('');    var val1    = _v1[0];    var setVal1    = _v1[1];
      var _calc = useState(false); var hasCalc = _calc[0];  var setHasCalc = _calc[1];

      // Compute range inline so any attr change (currency, multiplier, ranges) updates it live
      function fmt(n) { return n.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ','); }
      var v1Num   = parseFloat(val1);
      var isValid = v1Num > 0;
      var rangeStr = '';
      if (hasCalc && isValid) {
        var totalCost = v1Num * parseFloat(attrs.multiplier);
        var low  = Math.round(totalCost * parseFloat(attrs.range_low));
        var high = Math.round(totalCost * parseFloat(attrs.range_high));
        var cur  = attrs.currency || '$';
        rangeStr = cur + fmt(low) + ' - ' + cur + fmt(high);
      }
      var showError      = hasCalc && !isValid;
      var showDisclaimer = hasCalc && isValid;

      function handleCalculate() { setHasCalc(true); }

      return el(Fragment, {},

        el(InspectorControls, {},
          el(PanelBody, { title: 'Calculator Settings', initialOpen: true },
            el(TextControl, {
              label: 'Title',
              value: attrs.title,
              onChange: function (v) { setAttr({ title: v }); },
            }),
            el(TextareaControl, {
              label: 'Description',
              value: attrs.description,
              onChange: function (v) { setAttr({ description: v }); },
            }),
            el(TextControl, {
              label: 'Input Label (e.g. Length)',
              value: attrs.val_1,
              onChange: function (v) { setAttr({ val_1: v }); },
            }),
            el(TextControl, {
              label: 'Output Label',
              value: attrs.output_title,
              onChange: function (v) { setAttr({ output_title: v }); },
            }),
            el(TextControl, {
              label: 'Currency Symbol',
              value: attrs.currency,
              onChange: function (v) { setAttr({ currency: v }); },
            }),
            el(TextControl, {
              label: 'Cost Per Run (number)',
              value: String(attrs.multiplier),
              type: 'number',
              onChange: function (v) { setAttr({ multiplier: parseFloat(v) || 0 }); },
            }),
            el(SelectControl, {
              label: 'Low Range %',
              value: attrs.range_low,
              options: rangeLowOptions,
              onChange: function (v) { setAttr({ range_low: v }); },
            }),
            el(SelectControl, {
              label: 'High Range %',
              value: attrs.range_high,
              options: rangeHighOptions,
              onChange: function (v) { setAttr({ range_high: v }); },
            }),
            el(TextControl, {
              label: 'Error Message',
              value: attrs.error_message,
              onChange: function (v) { setAttr({ error_message: v }); },
            }),
            el(TextareaControl, {
              label: 'Disclaimer',
              value: attrs.disclaimer,
              onChange: function (v) { setAttr({ disclaimer: v }); },
            })
          )
        ),

        el('div', { className: 'roughest-widget-container' },
          attrs.title       ? el('h3', {}, attrs.title)       : null,
          attrs.description ? el('p',  {}, attrs.description) : null,
          el('form', { onSubmit: function (e) { e.preventDefault(); handleCalculate(); } },
            el('div', { className: 'roughest-field', style: { marginBottom: '1em' } },
              el('label', { style: { display: 'block', marginBottom: '4px' } }, attrs.val_1),
              el('input', {
                type: 'number', className: 'roughest-inputs',
                style: { width: '100%', boxSizing: 'border-box', padding: '0.4em 0.6em', minHeight: '2.5em', fontSize: '1em' },
                value: val1, onChange: function (e) { setVal1(e.target.value); },
              })
            ),
            el('p', {}, attrs.output_title, ' ', el('strong', {}, rangeStr)),
            el('input', { type: 'button', value: 'Calculate', onClick: handleCalculate,
              style: { marginTop: '8px', cursor: 'pointer', padding: '0.4em 1.2em', minHeight: '2.5em', fontSize: '1em' } }),
            el('div', { className: 'roughest-notes' },
              showError      ? el('p', { className: 'roughest-warning-text' }, attrs.error_message) : null,
              showDisclaimer ? el('p', {}, attrs.disclaimer) : null
            )
          )
        )
      );
    },

    save: function () { return null; }, // Dynamic block — rendered by PHP
  });

})();
