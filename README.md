# Infrangible Checkout Agreements

Optional agreements in the checkout, for example "I would like to receive a request for a review by email". The choice of
the customer is stored with the order, with the exact text and the time.

Magento can only show agreements that customers have to accept, or a text without a checkbox. It checks the required
agreements, but does not store them.

## Optional agreements

1. Enable the agreements of Magento: Stores > Configuration > Sales > Checkout > Checkout Options > Enable Terms and
   Conditions.
2. Create an agreement under Stores > Settings > Terms and Conditions and select "Optionally" in the field "Applied".

The checkbox is never selected in advance, as this would not be a valid consent in the European Union. Orders without the
consent work as usual.

The checkbox is shown in the checkout, in the checkout with several addresses and on the review page of PayPal.

## Stored agreements

The module stores all agreements with a checkbox, the optional and the required ones, and whether the customer selected
them. They are shown:

- on the page of the order in the admin, with the text that the customer saw
- under Sales > Operations > Checkout Agreements, with filters and an export as CSV file, for example of all customers
  who agreed to an agreement

The agreements cannot be changed in the admin. They are deleted together with the order.

Nothing is stored for orders that were created in the admin, or if the API sends no agreements with the payment method.

The list needs the permission "Checkout Agreements". On the page of an order, everyone who can open it sees them.

## Good to know

- The module only stores the consent. It does not send emails and does not subscribe to the newsletter.
- A withdrawal of the consent is not recorded. The program that uses the consent has to take care of it.
- API: send the IDs of the selected agreements as extension attribute `agreement_ids` of the payment method, like for the
  required agreements of Magento. An empty list stores that the customer did not agree.
- The module has its own template of the checkboxes. A theme with its own version of
  `Magento_CheckoutAgreements/checkout/checkout-agreements.html` has to replace
  `Infrangible_CheckoutAgreement/checkout/checkout-agreements.html` instead.

## Hyvä

Works in shops with a Hyvä theme that use the checkout of Magento, which Hyvä provides as
[Luma checkout](https://github.com/hyva-themes/magento2-luma-checkout). Hyvä Checkout is not supported.

## Requirements

- Magento Open Source or Adobe Commerce 2.4.6 or newer
- PHP 8.1 or newer

## Installation

```bash
composer require infrangible/m2-checkout-agreement
bin/magento module:enable Infrangible_CheckoutAgreement
bin/magento setup:upgrade
```

## License

MIT, see [LICENSE](LICENSE).
