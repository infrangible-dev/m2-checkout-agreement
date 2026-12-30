<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CheckoutAgreement\Controller\Adminhtml\Consent;

use Infrangible\CheckoutAgreement\Traits\Consent;
use Magento\Framework\Model\AbstractModel;

/**
 * Exports the selected agreements as CSV file.
 */
class MassExport extends \Infrangible\BackendWidget\Controller\Backend\Object\MassExport
{
    use Consent;

    /**
     * Prevents that a spreadsheet runs a formula, because the customers enter their email address themselves.
     *
     * @param AbstractModel $object
     *
     * @return void
     */
    protected function beforeExport(AbstractModel $object): void
    {
        $email = $object->getData('email');

        if (is_string($email) && preg_match('/^[=+\-@\t\r]/', $email) === 1) {
            $object->setData('email', "'" . $email);
        }
    }
}
