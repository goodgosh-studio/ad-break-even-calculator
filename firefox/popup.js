'use strict';

const form = document.querySelector('form');
const currency = document.getElementById('currency');
const revenue = document.getElementById('revenue');
const costs = document.getElementById('costs');
const profit = document.getElementById('profit');
const breakEvenCpa = document.getElementById('break-even-cpa');
const breakEvenRoas = document.getElementById('break-even-roas');
const statusMessage = document.getElementById('status');
const target = document.getElementById('target');
const targetCpa = document.getElementById('target-cpa');
const targetRoas = document.getElementById('target-roas');
const targetStatus = document.getElementById('target-status');
const ratio = new Intl.NumberFormat('en-GB', { minimumFractionDigits: 2, maximumFractionDigits: 2 });

let hasCalculated = false;

function showResults() {
  const netRevenue = Math.round(revenue.valueAsNumber * 100);
  const variableCosts = Math.round(costs.valueAsNumber * 100);
  const availableSpend = netRevenue - variableCosts;
  const money = new Intl.NumberFormat('en-GB', { style: 'currency', currency: currency.value });
  const formatSpend = amount => amount >= 0 ? money.format(amount / 100) : '—';
  const formatRoas = amount => amount > 0 ? ratio.format(netRevenue / amount) + '×' : '—';

  breakEvenCpa.textContent = formatSpend(availableSpend);
  breakEvenRoas.textContent = formatRoas(availableSpend);
  statusMessage.textContent = availableSpend > 0
    ? formatSpend(availableSpend) + ' is left after variable costs.'
    : 'No positive ad spend breaks even with these figures.';

  target.hidden = profit.value === '';
  if (target.hidden) {
    return;
  }

  const targetSpend = availableSpend - Math.round(profit.valueAsNumber * 100);
  targetCpa.textContent = formatSpend(targetSpend);
  targetRoas.textContent = formatRoas(targetSpend);
  targetStatus.hidden = targetSpend > 0;
  targetStatus.textContent = targetSpend > 0 ? '' : 'No positive ad spend leaves that amount after variable costs.';
}

form.addEventListener('submit', event => {
  event.preventDefault();
  hasCalculated = true;
  showResults();
});

form.addEventListener('input', () => {
  if (!hasCalculated) {
    return;
  }

  if (form.checkValidity()) {
    showResults();
    return;
  }

  breakEvenCpa.textContent = '—';
  breakEvenRoas.textContent = '—';
  statusMessage.textContent = 'Enter valid order figures to see your results.';
  target.hidden = true;
});

document.getElementById('example').addEventListener('click', () => {
  revenue.value = '60';
  costs.value = '36';
  profit.value = '6';
  form.requestSubmit();
});
