<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CheckoutAgreement\Block\Adminhtml\Consent\Grid;

use FeWeDev\Base\Variables;
use Magento\Backend\Block\Context;
use Magento\Backend\Block\Widget\Grid\Column\Renderer\AbstractRenderer;
use Magento\Framework\DataObject;

/**
 * Shows the number of the order, linked to its page.
 */
class OrderNumber extends AbstractRenderer
{
    /**
     * @param Context $context
     * @param Variables $variables
     * @param array $data
     * @phpstan-param array<string, mixed> $data
     */
    public function __construct(Context $context, protected Variables $variables, array $data = [])
    {
        parent::__construct($context, $data);
    }

    /**
     * Returns the link.
     *
     * @param DataObject $row
     *
     * @return string
     */
    public function render(DataObject $row): string
    {
        return sprintf(
            '<a href="%s">%s</a>',
            $this->_escaper->escapeUrl($this->getUrl('sales/order/view', ['order_id' => $row->getData('order_id')])),
            $this->_escaper->escapeHtml($this->variables->stringValueOrDefault($row->getData('order_number')))
        );
    }
}
