<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CheckoutAgreement\Model;

use FeWeDev\Base\Variables;
use Infrangible\Core\Helper\Agreement as AgreementHelper;
use Infrangible\Core\Helper\Stores;
use Magento\CheckoutAgreements\Model\Agreement;
use Magento\CheckoutAgreements\Model\AgreementModeOptions;
use Magento\CheckoutAgreements\Model\AgreementsProvider;
use Magento\Framework\Exception\LocalizedException;
use Magento\Quote\Model\Quote;
use Magento\Sales\Model\Order;

/**
 * Stores with an order which agreements the customer saw and selected.
 */
class Recorder
{
    /**
     * @param ResourceModel\Selection $selection
     * @param ResourceModel\Consent $consent
     * @param AgreementHelper $agreementHelper
     * @param Stores $storeHelper
     * @param Variables $variables
     */
    public function __construct(
        protected ResourceModel\Selection $selection,
        protected ResourceModel\Consent $consent,
        protected AgreementHelper $agreementHelper,
        protected Stores $storeHelper,
        protected Variables $variables
    ) {
    }

    /**
     * Stores the agreements with a checkbox and whether the customer selected them.
     *
     * Orders of the admin have no selection, because nobody saw the agreements.
     *
     * @param Order $order
     * @param Quote $quote
     *
     * @return void
     * @throws LocalizedException
     */
    public function record(Order $order, Quote $quote): void
    {
        $agreementIds = $this->selection->getAgreementIds($this->variables->intValue($quote->getId()));
        $storeId = $this->variables->intValue($order->getStoreId());

        if ($agreementIds === null || ! $this->isEnabled($storeId)) {
            return;
        }

        $collection = $this->agreementHelper->getAgreementCollection();
        $collection->addStoreFilter($storeId);
        $collection->addFieldToFilter('is_active', '1');
        $collection->addFieldToFilter('mode', ['in' => [AgreementModeOptions::MODE_MANUAL, AgreementMode::OPTIONAL]]);

        foreach ($collection->getItems() as $agreement) {
            if (! $agreement instanceof Agreement) {
                continue;
            }

            $agreementId = $this->variables->intValue($agreement->getId());

            $this->consent->add(
                [
                    'order_id' => $this->variables->intValue($order->getId()),
                    'order_number' => $order->getIncrementId(),
                    'store_id' => $storeId,
                    'email' => $order->getCustomerEmail(),
                    'agreement_id' => $agreementId,
                    'name' => $agreement->getName(),
                    'is_agreed' => in_array($agreementId, $agreementIds, true) ? 1 : 0
                ],
                $this->variables->stringValueOrDefault($agreement->getData('checkbox_text')),
                $this->variables->stringValueOrDefault($agreement->getData('content')),
                (bool)$agreement->getData('is_html')
            );
        }
    }

    /**
     * Tells whether the store shows agreements in the checkout.
     *
     * @param int $storeId
     *
     * @return bool
     */
    private function isEnabled(int $storeId): bool
    {
        return $this->storeHelper->getStoreConfigFlag(AgreementsProvider::PATH_ENABLED, false, $storeId);
    }
}
