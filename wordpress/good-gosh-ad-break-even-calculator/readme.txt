=== GOOD GOSH! Ad Break-Even Calculator ===
Contributors: goodgosh
Tags: calculator, ecommerce, advertising, marketing
Requires at least: 6.3
Tested up to: 7.1
Requires PHP: 7.4
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Add a first-order break-even CPA and ROAS calculator to a WordPress page with a shortcode.

== Description ==

Give merchants a way to see how much they can spend on ads to acquire a first order. Visitors enter net order revenue and variable costs. The calculator shows the maximum cost per acquisition (CPA) and the return on ad spend (ROAS) needed to break even. An optional profit target shows the CPA and ROAS needed to retain that amount after ads.

* Works with the Shortcode block and the Classic Editor.
* Supports GBP, USD, EUR, CAD and AUD.
* Includes an example visitors can load with one click.
* Runs the calculation in the visitor's browser and stores no figures.
* Works without an account, API key, external service or ecommerce integration.

[Read the installation and usage guide](https://goodgosh.studio/ad-break-even-calculator-wordpress-guide/) for shortcode examples and a worked calculation.

== Installation ==

1. Install and activate the plugin.
2. Open the page or post where you want the calculator.
3. Add a Shortcode block and paste `[goodgosh_ad_break_even]`. In the Classic Editor, paste the shortcode on its own line.
4. Preview the page and select **Use example** to see the results.

To default to US dollars, use `[goodgosh_ad_break_even currency="USD"]`. Visitors can switch to another supported currency in the calculator.

== Frequently Asked Questions ==

= What should go into the costs field? =

Use variable costs for one order, including the product, fulfilment, shipping you pay and transaction fees. Enter revenue after discounts, refunds and applicable sales tax. Count each deduction once.

= How is break-even calculated? =

Net order revenue minus variable costs gives the amount available to spend on ads. Divide net revenue by that amount to get break-even ROAS. If the amount is zero or negative, there is no positive ad spend that breaks even.

= Do I need an ecommerce plugin or an ad account? =

No. The calculator uses the figures entered on the page. It does not connect to a store, ad platform or other service.

= Does the estimate include repeat purchases or fixed overheads? =

It uses the first order only and assumes one acquisition per order. Rent, salaries, subscriptions and repeat orders are outside the calculation.

== Changelog ==

= 1.0.0 =
* First release with break-even and target CPA and ROAS, a shortcode, and five currency options.
