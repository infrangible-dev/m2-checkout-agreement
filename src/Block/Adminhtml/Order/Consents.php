<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CheckoutAgreement\Block\Adminhtml\Order;

use FeWeDev\Base\Variables;
use Infrangible\CheckoutAgreement\Model\ResourceModel\Consent;
use Magento\Backend\Block\Template;
use Magento\Backend\Block\Template\Context;
use Magento\Framework\Exception\LocalizedException;

/**
 * Shows the agreements on the page of an order.
 */
class Consents extends Template
{
    /**
     * @param Context $context
     * @param Consent $consent
     * @param Variables $variables
     * @param array $data
     * @phpstan-param array<string, mixed> $data
     */
    public function __construct(
        Context $context,
        protected Consent $consent,
        protected Variables $variables,
        array $data = []
    ) {
        parent::__construct($context, $data);
    }

    /**
     * Returns the agreements of the order with their texts, without HTML.
     *
     * @return array
     * @phpstan-return array<int, array{name: string, isAgreed: bool, checkboxText: string, content: string}>
     */
    public function getConsents(): array
    {
        $orderId = $this->getRequest()->getParam('order_id');
        $consents = [];

        try {
            $rows = is_numeric($orderId) ? $this->consent->getOrderConsents((int)$orderId) : [];
        } catch (LocalizedException $exception) {
            $this->_logger->error($exception);

            return [];
        }

        foreach ($rows as $row) {
            $isHtml = (bool)$row[ 'is_html' ];

            $consents[] = [
                'name' => $this->variables->stringValueOrDefault($row[ 'name' ]),
                'isAgreed' => (bool)$row[ 'is_agreed' ],
                'checkboxText' => $this->getPlainText($row[ 'checkbox_text' ], $isHtml),
                'content' => $this->getPlainText($row[ 'content' ], $isHtml)
            ];
        }

        return $consents;
    }

    /**
     * Returns a text without HTML.
     *
     * @param mixed $value
     * @param bool $isHtml
     *
     * @return string
     */
    private function getPlainText(mixed $value, bool $isHtml): string
    {
        $text = $this->variables->stringValueOrDefault($value);

        if ($isHtml) {
            // phpcs:ignore Magento2.Functions.DiscouragedFunction -- the template escapes the text again
            $text = html_entity_decode($this->stripTags($text), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        }

        return trim($text);
    }
}
