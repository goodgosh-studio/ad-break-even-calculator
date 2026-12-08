GOOD GOSH! Ad Budget Calculator
=================================

Use this open-source batch calculator to estimate the maximum first-order
cost per acquisition (CPA) after product costs, delivery, fees and refunds.
For a single order scenario, use the
`live Ad Break-Even Calculator <https://goodgosh.studio/ad-break-even-calculator/>`_.
For the return-adjusted worked example and model assumptions, see the
`GOOD GOSH! studio guide <https://goodgosh.studio/return-adjusted-ad-budget/>`_.

Quick start
-----------

Requires Python 3.10 or newer. Install the published package and run it
against a UTF-8 CSV:

.. code-block:: console

   python -m pip install goodgosh-adbudget==0.1.0
   goodgosh-adbudget example.csv > results.csv

Use the :download:`bundled example <example.csv>`. Each row is a separate scenario.
Enter average order figures excluding tax and in one consistent currency.
Use a fraction for returns: ``0.20`` means 20%.

Worked example
--------------

For a £60 order with £18 product cost, £5 outbound cost and £2 in fees,
a kept order contributes £35 before ads. If a returned order is fully
refunded, with £12 recovered stock and £4 return handling, it costs £17.
At a 20% return rate, the expected contribution is
``0.8 × £35 + 0.2 × (−£17) = £24.60``. Paying a £27 CPA would leave a
£2.40 loss per acquired order before fixed overheads.

Reading the results
-------------------

The break-even CPA is expected contribution before ads. The model's
break-even ROAS uses expected revenue net of refunds divided by the
break-even CPA; a blank value means that no positive paid-acquisition
budget is available. The model assumes full product refunds and excludes
fixed costs, repeat purchases and timing differences. It is a planning
tool, not a forecast or an ad-platform reporting metric.

The CSV is processed on your own computer. Running the calculator does
not require a platform account or a network connection.

`Source distribution and licence information on PyPI <https://pypi.org/project/goodgosh-adbudget/0.1.0/>`_.
