( function ( i18n ) {
	'use strict';

	const { __, sprintf } = i18n;

	function initCalculator( calculator ) {
		const form = calculator.querySelector( 'form' );
		const currency = form.querySelector( '[data-currency]' );
		const revenue = form.querySelector( '[data-revenue]' );
		const costs = form.querySelector( '[data-costs]' );
		const profit = form.querySelector( '[data-profit]' );
		const target = calculator.querySelector( '[data-target]' );
		const results = Object.fromEntries(
			Array.from( calculator.querySelectorAll( '[data-result]' ), ( element ) => [
				element.dataset.result,
				element,
			] )
		);
		const locale = calculator.dataset.locale.match( /^[a-z]{2,3}(?:-[a-z]{4})?(?:-[a-z]{2}|-\d{3})?(?=-|$)/i )?.[ 0 ];
		const ratio = new Intl.NumberFormat( locale, {
			minimumFractionDigits: 2,
			maximumFractionDigits: 2,
		} );
		let hasCalculated = false;

		function showResults() {
			const netRevenue = Math.round( revenue.valueAsNumber * 100 );
			const variableCosts = Math.round( costs.valueAsNumber * 100 );
			const adSpend = netRevenue - variableCosts;
			const money = new Intl.NumberFormat( locale, { style: 'currency', currency: currency.value } );
			const cpa = ( amount ) => amount >= 0 ? money.format( amount / 100 ) : '—';
			const roas = ( amount ) => amount > 0 ? ratio.format( netRevenue / amount ) + '×' : '—';

			results.breakEvenCpa.textContent = cpa( adSpend );
			results.breakEvenRoas.textContent = roas( adSpend );
			results.status.textContent = adSpend > 0
				? sprintf(
					/* translators: %s: Formatted sum available for advertising. */
					__( '%s is left after variable costs.', 'good-gosh-ad-break-even-calculator' ),
					cpa( adSpend )
				)
				: __( 'No positive ad spend breaks even with these order numbers.', 'good-gosh-ad-break-even-calculator' );

			target.hidden = profit.value === '';
			if ( target.hidden ) {
				return;
			}

			const profitGoal = Math.round( profit.valueAsNumber * 100 );
			const targetSpend = adSpend - profitGoal;
			results.targetCpa.textContent = cpa( targetSpend );
			results.targetRoas.textContent = roas( targetSpend );
			results.targetStatus.hidden = targetSpend > 0;
			results.targetStatus.textContent = targetSpend > 0
				? ''
				: __( 'No positive ad spend leaves that amount after variable costs.', 'good-gosh-ad-break-even-calculator' );
		}

		form.addEventListener( 'submit', ( event ) => {
			event.preventDefault();
			hasCalculated = true;
			showResults();
		} );

		form.addEventListener( 'input', () => {
			if ( ! hasCalculated ) {
				return;
			}

			if ( [ revenue, costs, profit ].every( ( input ) => input.validity.valid ) ) {
				showResults();
				return;
			}

			results.breakEvenCpa.textContent = '—';
			results.breakEvenRoas.textContent = '—';
			results.status.textContent = __( 'Enter valid order numbers to see your results.', 'good-gosh-ad-break-even-calculator' );
			target.hidden = true;
		} );

		form.querySelector( '[data-example]' ).addEventListener( 'click', () => {
			revenue.value = '60';
			costs.value = '36';
			profit.value = '6';
			form.requestSubmit();
		} );

		form.querySelector( 'fieldset' ).disabled = false;
	}

	document.querySelectorAll( '[data-ggabec]' ).forEach( initCalculator );
} )( wp.i18n );
