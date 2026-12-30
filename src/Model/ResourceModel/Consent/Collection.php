<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CheckoutAgreement\Model\ResourceModel\Consent;

use Infrangible\CheckoutAgreement\Model\Consent;
use Magento\Framework\Model\ResourceModel\Db\Collection\AbstractCollection;

/**
 * The agreements of the orders.
 */
class Collection extends AbstractCollection
{
    /**
     * Initializes the model and resource model.
     *
     * @return void
     */
    protected function _construct(): void
    {
        $this->_init(Consent::class, \Infrangible\CheckoutAgreement\Model\ResourceModel\Consent::class);
    }
}
