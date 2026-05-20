/* RoughEst - Instant Estimate Calculator / Built By ConnorOnTheWeb */

document.addEventListener('DOMContentLoaded', () => {

  function numberWithCommas(x) {
    return x.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ',');
  }

  // RoughEst Run Calculator
  const runWidgets = Array.from(
    document.getElementsByClassName('roughest-unique-run')
  );

  if (runWidgets.length) {
    for (let i = 0; i < runWidgets.length; i++) {
      const str = runWidgets[i].value;

      document.getElementById('calculate-' + str).onclick = function () {
        const currentWidget = this.dataset.widgetId;

        const roughestVal1 = document.getElementById('val-1-' + currentWidget).value;
        const roughestMult = document.getElementById('mult-' + currentWidget).value;
        const roughestLow  = document.getElementById('range-low-' + currentWidget).value;
        const roughestHigh = document.getElementById('range-high-' + currentWidget).value;

        if (!roughestVal1) {
          document.getElementById('validation-' + currentWidget).classList.remove('roughest-display-none');
          document.getElementById('disclaimer-' + currentWidget).classList.add('roughest-display-none');
          document.getElementById('range-' + currentWidget).innerHTML = '';
          return;
        } else {
          document.getElementById('validation-' + currentWidget).classList.add('roughest-display-none');
          document.getElementById('disclaimer-' + currentWidget).classList.remove('roughest-display-none');
        }

        const totalCost  = parseFloat(roughestVal1) * parseFloat(roughestMult);
        const rangeLow   = (totalCost * parseFloat(roughestLow)).toFixed(0);
        const rangeHigh  = (totalCost * parseFloat(roughestHigh)).toFixed(0);
        const currencyEl = document.getElementById('currency-' + currentWidget);
        const currency   = currencyEl ? currencyEl.value : '$';
        const theRange   = currency + numberWithCommas(rangeLow) + ' - ' + currency + numberWithCommas(rangeHigh);

        document.getElementById('range-' + currentWidget).innerHTML = theRange;
      };
    }
  }

  // RoughEst Sqft Calculator
  const sqftWidgets = Array.from(
    document.getElementsByClassName('roughest-unique-sqft')
  );

  if (sqftWidgets.length) {
    for (let i = 0; i < sqftWidgets.length; i++) {
      const str = sqftWidgets[i].value;

      document.getElementById('calculate-' + str).onclick = function () {
        const currentWidget = this.dataset.widgetId;

        const roughestVal1 = document.getElementById('val-1-' + currentWidget).value;
        const roughestVal2 = document.getElementById('val-2-' + currentWidget).value;
        const roughestMult = document.getElementById('mult-' + currentWidget).value;
        const roughestLow  = document.getElementById('range-low-' + currentWidget).value;
        const roughestHigh = document.getElementById('range-high-' + currentWidget).value;

        if (!roughestVal1 || !roughestVal2) {
          document.getElementById('validation-' + currentWidget).classList.remove('roughest-display-none');
          document.getElementById('disclaimer-' + currentWidget).classList.add('roughest-display-none');
          document.getElementById('range-' + currentWidget).innerHTML = '';
          return;
        } else {
          document.getElementById('validation-' + currentWidget).classList.add('roughest-display-none');
          document.getElementById('disclaimer-' + currentWidget).classList.remove('roughest-display-none');
        }

        const totalSqft  = parseFloat(roughestVal1) * parseFloat(roughestVal2);
        const totalCost  = totalSqft * parseFloat(roughestMult);
        const rangeLow   = (totalCost * parseFloat(roughestLow)).toFixed(0);
        const rangeHigh  = (totalCost * parseFloat(roughestHigh)).toFixed(0);
        const currencyEl = document.getElementById('currency-' + currentWidget);
        const currency   = currencyEl ? currencyEl.value : '$';
        const theRange   = currency + numberWithCommas(rangeLow) + ' - ' + currency + numberWithCommas(rangeHigh);

        document.getElementById('range-' + currentWidget).innerHTML = theRange;
      };
    }
  }

});

