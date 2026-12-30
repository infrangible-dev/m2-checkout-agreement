<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CheckoutAgreement\Model;

/**
 * The value of the module for the field "Applied" of an agreement, in addition to the values of Magento.
 *
 * Magento only requires agreements with its value "Manually", so agreements with this value never block an order.
 */
class AgreementMode
{
    /** The customer can agree, but does not have to. */
    public const OPTIONAL = 2;
}
