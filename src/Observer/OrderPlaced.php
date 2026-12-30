<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CheckoutAgreement\Observer;

use Exception;
use Infrangible\CheckoutAgreement\Model\Recorder;
use Magento\Framework\Event\Observer;
use Magento\Framework\Event\ObserverInterface;
use Magento\Quote\Model\Quote;
use Magento\Sales\Model\Order;
use Psr\Log\LoggerInterface;

/**
 * Stores the agreements with a new order, or with all orders of a checkout with several addresses.
 */
class OrderPlaced implements ObserverInterface
{
    /**
     * @param Recorder $recorder
     * @param LoggerInterface $logging
     */
    public function __construct(protected Recorder $recorder, protected LoggerInterface $logging)
    {
    }

    /**
     * Stores the agreements. An error does not stop the order, which is already saved.
     *
     * @param Observer $observer
     *
     * @return void
     */
    public function execute(Observer $observer): void
    {
        $quote = $observer->getData('quote');
        $orders = $observer->getData('orders') ?? [$observer->getData('order')];

        if (! $quote instanceof Quote || ! is_array($orders)) {
            return;
        }

        foreach ($orders as $order) {
            if (! $order instanceof Order) {
                continue;
            }

            try {
                $this->recorder->record($order, $quote);
            } catch (Exception $exception) {
                $this->logging->error($exception);
            }
        }
    }
}
