<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CheckoutAgreement\Plugin\Checkout\Api;

use Infrangible\CheckoutAgreement\Model\Selection;
use Magento\Quote\Api\Data\PaymentInterface;

/**
 * Remembers the agreements that a customer with an account selected.
 */
class PaymentInformationManagementInterface
{
    /**
     * @param Selection $selection
     */
    public function __construct(protected Selection $selection)
    {
    }

    /**
     * Remembers the agreements before the payment method is saved, which is also the first step of placing an order.
     *
     * @param \Magento\Checkout\Api\PaymentInformationManagementInterface $subject
     * @param int|string $cartId
     * @param PaymentInterface $paymentMethod
     *
     * @return void
     *
     * @noinspection PhpUnusedParameterInspection
     */
    public function beforeSavePaymentInformation(
        \Magento\Checkout\Api\PaymentInformationManagementInterface $subject,
        int|string $cartId,
        PaymentInterface $paymentMethod
    ): void {
        $this->selection->rememberPayment((int)$cartId, $paymentMethod);
    }
}
