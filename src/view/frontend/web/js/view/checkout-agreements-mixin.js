/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

define([], function () {
    'use strict';

    /**
     * An agreement of the configuration of the checkout.
     *
     * @typedef {Object} CheckoutAgreement
     * @property {String|Number} mode
     */

    const optionalMode = 2;

    return function (Component) {
        return Component.extend({
            defaults: {
                template: 'Infrangible_CheckoutAgreement/checkout/checkout-agreements'
            },

            /**
             * Tells whether the customer can agree, but does not have to.
             *
             * @param {CheckoutAgreement} agreement
             * @returns {Boolean}
             */
            isAgreementOptional: function (agreement) {
                return Number(agreement.mode) === optionalMode;
            }
        });
    };
});
