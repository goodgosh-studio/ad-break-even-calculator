<?php
/**
 * Plugin Name: GOOD GOSH! Ad Break-Even Calculator
 * Plugin URI: https://goodgosh.studio/ad-break-even-calculator-wordpress-guide/
 * Description: Add a first-order break-even CPA and ROAS calculator to a page with a shortcode.
 * Version: 1.0.0
 * Requires at least: 6.3
 * Requires PHP: 7.4
 * Author: GOOD GOSH!
 * License: GPL-2.0-or-later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: good-gosh-ad-break-even-calculator
 *
 * @package Good_Gosh_Ad_Break_Even_Calculator
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register shortcode and assets. The renderer enqueues them when needed.
 */
function ggabec_register_calculator() {
	$handle = 'good-gosh-ad-break-even-calculator';

	wp_register_style( $handle, plugins_url( 'assets/calculator.css', __FILE__ ), array(), '1.0.0' );
	wp_register_script(
		$handle,
		plugins_url( 'assets/calculator.js', __FILE__ ),
		array( 'wp-i18n' ),
		'1.0.0',
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);

	wp_set_script_translations( $handle, 'good-gosh-ad-break-even-calculator' );
	add_shortcode( 'goodgosh_ad_break_even', 'ggabec_render_calculator' );
}
add_action( 'init', 'ggabec_register_calculator' );

/**
 * Render an independent calculator with a supported default currency.
 *
 * @param array|string $attributes Shortcode attributes.
 * @return string Calculator HTML.
 */
function ggabec_render_calculator( $attributes ) {
	$attributes = shortcode_atts( array( 'currency' => 'GBP' ), $attributes, 'goodgosh_ad_break_even' );
	$currencies = array( 'GBP', 'USD', 'EUR', 'CAD', 'AUD' );
	$currency   = is_string( $attributes['currency'] ) ? strtoupper( trim( $attributes['currency'] ) ) : 'GBP';
	if ( ! in_array( $currency, $currencies, true ) ) {
		$currency = 'GBP';
	}

	$instance = wp_unique_id( 'ggabec-' );
	$locale   = str_replace( '_', '-', determine_locale() );

	wp_enqueue_style( 'good-gosh-ad-break-even-calculator' );
	wp_enqueue_script( 'good-gosh-ad-break-even-calculator' );

	ob_start();
	?>
	<section class="ggabec" data-ggabec data-locale="<?php echo esc_attr( $locale ); ?>" aria-label="<?php esc_attr_e( 'Ad break-even calculator', 'good-gosh-ad-break-even-calculator' ); ?>">
		<form class="ggabec__inputs" autocomplete="off">
			<h2 class="ggabec__heading"><?php esc_html_e( 'Your order numbers', 'good-gosh-ad-break-even-calculator' ); ?></h2>
			<fieldset disabled>
				<div class="ggabec__field">
					<label for="<?php echo esc_attr( $instance . '-currency' ); ?>"><?php esc_html_e( 'Currency', 'good-gosh-ad-break-even-calculator' ); ?></label>
					<select id="<?php echo esc_attr( $instance . '-currency' ); ?>" data-currency>
						<?php foreach ( $currencies as $code ) : ?>
							<option value="<?php echo esc_attr( $code ); ?>" <?php selected( $currency, $code ); ?>><?php echo esc_html( $code ); ?></option>
						<?php endforeach; ?>
					</select>
				</div>
				<div class="ggabec__field">
					<label for="<?php echo esc_attr( $instance . '-revenue' ); ?>"><?php esc_html_e( 'Net revenue per order', 'good-gosh-ad-break-even-calculator' ); ?></label>
					<input id="<?php echo esc_attr( $instance . '-revenue' ); ?>" type="number" inputmode="decimal" min="0.01" max="999999999.99" step="0.01" data-revenue aria-describedby="<?php echo esc_attr( $instance . '-revenue-help' ); ?>" required>
					<small id="<?php echo esc_attr( $instance . '-revenue-help' ); ?>"><?php esc_html_e( 'Use revenue after discounts, refunds and applicable sales tax.', 'good-gosh-ad-break-even-calculator' ); ?></small>
				</div>
				<div class="ggabec__field">
					<label for="<?php echo esc_attr( $instance . '-costs' ); ?>"><?php esc_html_e( 'Total variable costs per order', 'good-gosh-ad-break-even-calculator' ); ?></label>
					<input id="<?php echo esc_attr( $instance . '-costs' ); ?>" type="number" inputmode="decimal" min="0" max="999999999.99" step="0.01" data-costs aria-describedby="<?php echo esc_attr( $instance . '-costs-help' ); ?>" required>
					<small id="<?php echo esc_attr( $instance . '-costs-help' ); ?>"><?php esc_html_e( 'Include product, fulfilment, shipping you pay and transaction fees.', 'good-gosh-ad-break-even-calculator' ); ?></small>
				</div>
				<div class="ggabec__field">
					<label for="<?php echo esc_attr( $instance . '-profit' ); ?>"><?php esc_html_e( 'Profit you want left per order (optional)', 'good-gosh-ad-break-even-calculator' ); ?></label>
					<input id="<?php echo esc_attr( $instance . '-profit' ); ?>" type="number" inputmode="decimal" min="0" max="999999999.99" step="0.01" data-profit aria-describedby="<?php echo esc_attr( $instance . '-profit-help' ); ?>">
					<small id="<?php echo esc_attr( $instance . '-profit-help' ); ?>"><?php esc_html_e( 'Enter the amount you want to keep after ads and before fixed overheads.', 'good-gosh-ad-break-even-calculator' ); ?></small>
				</div>
				<div class="ggabec__actions">
					<button type="submit"><?php esc_html_e( 'Calculate', 'good-gosh-ad-break-even-calculator' ); ?></button>
					<button type="button" data-example><?php esc_html_e( 'Use example', 'good-gosh-ad-break-even-calculator' ); ?></button>
				</div>
			</fieldset>
			<noscript><p><?php esc_html_e( 'Enable JavaScript to use this calculator.', 'good-gosh-ad-break-even-calculator' ); ?></p></noscript>
		</form>

		<div class="ggabec__results" aria-live="polite" aria-atomic="true">
			<h2 class="ggabec__heading"><?php esc_html_e( 'Your break-even numbers', 'good-gosh-ad-break-even-calculator' ); ?></h2>
			<dl class="ggabec__figures">
				<div>
					<dt><?php esc_html_e( 'Break-even CPA', 'good-gosh-ad-break-even-calculator' ); ?></dt>
					<dd data-result="breakEvenCpa">—</dd>
				</div>
				<div>
					<dt><?php esc_html_e( 'Break-even ROAS', 'good-gosh-ad-break-even-calculator' ); ?></dt>
					<dd data-result="breakEvenRoas">—</dd>
				</div>
			</dl>
			<p data-result="status"><?php esc_html_e( 'Enter your order numbers or try the example.', 'good-gosh-ad-break-even-calculator' ); ?></p>
			<div class="ggabec__target" data-target hidden>
				<h3 class="ggabec__heading"><?php esc_html_e( 'With your profit target', 'good-gosh-ad-break-even-calculator' ); ?></h3>
				<dl class="ggabec__figures">
					<div>
						<dt><?php esc_html_e( 'Target CPA', 'good-gosh-ad-break-even-calculator' ); ?></dt>
						<dd data-result="targetCpa">—</dd>
					</div>
					<div>
						<dt><?php esc_html_e( 'Target ROAS', 'good-gosh-ad-break-even-calculator' ); ?></dt>
						<dd data-result="targetRoas">—</dd>
					</div>
				</dl>
				<p data-result="targetStatus" hidden></p>
			</div>
			<p class="ggabec__scope"><?php esc_html_e( 'CPA is cost per acquisition. ROAS is return on ad spend. Results cover the first order before fixed overheads.', 'good-gosh-ad-break-even-calculator' ); ?></p>
		</div>
	</section>
	<?php
	return ob_get_clean();
}
