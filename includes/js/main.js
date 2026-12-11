/* RoughEst - Instant Estimate Calculator / Built By ConnorOnTheWeb */

document.addEventListener('DOMContentLoaded', function () {

  function numberWithCommas(x) {
    return x.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ',');
  }

  function byId(prefix, id) {
    return document.getElementById(prefix + id);
  }

  function setVisible(element, visible) {
    if (element) {
      element.classList.toggle('roughest-display-none', !visible);
    }
  }

  /**
   * Wire up one calculator.
   *
   * @param {string} id     The calculator's unique id.
   * @param {number} fields Number of value inputs (1 = run, 2 = sqft).
   */
  function initCalculator(id, fields) {
    var button = byId('calculate-', id);
    if (!button || button.dataset.roughestReady) {
      return;
    }
    button.dataset.roughestReady = '1';

    function calculate(event) {
      if (event) {
        event.preventDefault();
      }

      var output     = byId('range-', id);
      var validation = byId('validation-', id);
      var disclaimer = byId('disclaimer-', id);

      var total = parseFloat(byId('mult-', id).value) || 0;
      var valid = true;

      for (var n = 1; n <= fields; n++) {
        var value = parseFloat(byId('val-' + n + '-', id).value);
        if (!(value > 0)) {
          valid = false;
          break;
        }
        total *= value;
      }

      setVisible(validation, !valid);
      setVisible(disclaimer, valid);

      if (!valid) {
        output.textContent = '';
        return;
      }

      var low        = Math.round(total * parseFloat(byId('range-low-', id).value));
      var high       = Math.round(total * parseFloat(byId('range-high-', id).value));
      var currencyEl = byId('currency-', id);
      var currency   = currencyEl && currencyEl.value ? currencyEl.value : '$';

      // textContent, not innerHTML: the currency symbol is user-supplied.
      output.textContent = currency + numberWithCommas(low) + ' - ' + currency + numberWithCommas(high);
    }

    // Submitting the form (Calculate button or Enter in an input) runs the calculation.
    var form = button.form;
    if (form) {
      form.addEventListener('submit', calculate);
    } else {
      button.addEventListener('click', calculate);
    }
  }

  var types = { run: 1, sqft: 2 };

  Object.keys(types).forEach(function (type) {
    var markers = document.querySelectorAll('.roughest-unique-' + type);
    Array.prototype.forEach.call(markers, function (marker) {
      initCalculator(marker.value, types[type]);
    });
  });

});
