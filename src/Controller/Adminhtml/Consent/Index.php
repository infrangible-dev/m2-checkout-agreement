<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CheckoutAgreement\Controller\Adminhtml\Consent;

use Infrangible\CheckoutAgreement\Traits\Consent;

/**
 * Shows the agreements of the orders.
 */
class Index extends \Infrangible\BackendWidget\Controller\Backend\Object\Index
{
    use Consent;

    /**
     * Uses the name of the page as its headline, as Magento shows the name of the menu group "Operations" otherwise.
     *
     * @param string $action
     *
     * @return void
     */
    protected function finishAction(string $action): void
    {
        parent::finishAction($action);

        $this->_view->getPage()->getConfig()->getTitle()->prepend($this->getTitle());
    }
}
