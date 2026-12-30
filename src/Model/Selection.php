<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CheckoutAgreement\Model;

use Exception;
use Magento\Quote\Api\Data\PaymentInterface;
use Psr\Log\LoggerInterface;

/**
 * Remembers the agreements that the customer selected in the checkout until the order is placed.
 *
 * Some payment methods place the order in a later request, for example when the customer returns from the payment
 * provider, and this request does not contain the agreements.
 */
class Selection
{
    /**
     * @param ResourceModel\Selection $resource
     * @param LoggerInterface $logging
     */
    public function __construct(protected ResourceModel\Selection $resource, protected LoggerInterface $logging)
    {
    }

    /**
     * Remembers the agreements that were sent with the payment method, if there are any.
     *
     * @param int $quoteId
     * @param PaymentInterface $payment
     *
     * @return void
     */
    public function rememberPayment(int $quoteId, PaymentInterface $payment): void
    {
        $agreementIds = $payment->getExtensionAttributes()?->getAgreementIds();

        if (is_array($agreementIds)) {
            $this->remember($quoteId, $agreementIds);
        }
    }

    /**
     * Remembers the selected agreements. An error does not stop the order.
     *
     * @param int $quoteId
     * @param array $agreementIds
     * @phpstan-param array<int|string, mixed> $agreementIds
     *
     * @return void
     */
    public function remember(int $quoteId, array $agreementIds): void
    {
        $ids = [];

        foreach ($agreementIds as $agreementId) {
            if (is_numeric($agreementId) && (int)$agreementId > 0) {
                $ids[ (int)$agreementId ] = (int)$agreementId;
            }
        }

        try {
            $this->resource->save($quoteId, array_values($ids));
        } catch (Exception $exception) {
            $this->logging->error($exception);
        }
    }
}
