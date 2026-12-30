<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CheckoutAgreement\Observer;

use Exception;
use FeWeDev\Base\Variables;
use Infrangible\CheckoutAgreement\Model\Selection;
use Magento\Checkout\Model\Session;
use Magento\Framework\App\Request\Http;
use Magento\Framework\Event\Observer;
use Magento\Framework\Event\ObserverInterface;
use Psr\Log\LoggerInterface;

/**
 * Remembers the agreements that were selected on a page with a form: the review page of PayPal and the checkout with
 * several addresses.
 */
class AgreementsPosted implements ObserverInterface
{
    /**
     * @param Selection $selection
     * @param Session $checkoutSession
     * @param Variables $variables
     * @param LoggerInterface $logging
     */
    public function __construct(
        protected Selection $selection,
        protected Session $checkoutSession,
        protected Variables $variables,
        protected LoggerInterface $logging
    ) {
    }

    /**
     * Remembers the agreements before the order is placed.
     *
     * PayPal also comes to this page without a form, if there is no review page. The agreements of the checkout are
     * kept then.
     *
     * @param Observer $observer
     *
     * @return void
     */
    public function execute(Observer $observer): void
    {
        $request = $observer->getData('request');

        if (! $request instanceof Http || ! $request->isPost()) {
            return;
        }

        $agreements = $request->getPost('agreement');

        try {
            $quoteId = $this->checkoutSession->getQuote()->getId();
        } catch (Exception $exception) {
            $this->logging->error($exception);

            return;
        }

        if ($quoteId !== null) {
            $this->selection->remember(
                $this->variables->intValue($quoteId),
                is_array($agreements) ? array_keys($agreements) : []
            );
        }
    }
}
