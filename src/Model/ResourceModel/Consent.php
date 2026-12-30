<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CheckoutAgreement\Model\ResourceModel;

use Magento\Framework\DB\Adapter\AdapterInterface;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Model\ResourceModel\Db\AbstractDb;

/**
 * The agreements of the orders.
 *
 * The texts are in an own table and only saved again when they change, as terms and conditions can be long.
 */
class Consent extends AbstractDb
{
    private const TEXT_TABLE = 'infrangible_checkoutagreement_text';

    /**
     * Initializes the table and its primary key.
     *
     * @return void
     */
    protected function _construct(): void
    {
        $this->_init('infrangible_checkoutagreement_consent', 'consent_id');
    }

    /**
     * Adds an agreement to an order, with the texts that the customer saw.
     *
     * @param array $data
     * @phpstan-param array<string, int|string|null> $data
     * @param string $checkboxText
     * @param string $content
     * @param bool $isHtml
     *
     * @return void
     * @throws LocalizedException
     */
    public function add(array $data, string $checkboxText, string $content, bool $isHtml): void
    {
        $data[ 'text_id' ] = $this->getTextId($checkboxText, $content, $isHtml);

        $this->getSalesConnection()->insertOnDuplicate($this->getMainTable(), $data, ['is_agreed', 'text_id']);
    }

    /**
     * Returns the agreements of an order with their texts.
     *
     * @param int $orderId
     *
     * @return array
     * @phpstan-return array<int, array<string, mixed>>
     * @throws LocalizedException
     */
    public function getOrderConsents(int $orderId): array
    {
        $connection = $this->getSalesConnection();

        $select = $connection->select();
        $select->from(['consent' => $this->getMainTable()]);
        $select->join(
            ['agreement_text' => $this->getTable(self::TEXT_TABLE)],
            'agreement_text.text_id = consent.text_id',
            ['checkbox_text', 'content', 'is_html']
        );
        $select->where('consent.order_id = ?', $orderId);
        $select->order('consent.consent_id ASC');

        return $connection->fetchAll($select);
    }

    /**
     * Returns the ID of the texts, which are saved if they are new.
     *
     * @param string $checkboxText
     * @param string $content
     * @param bool $isHtml
     *
     * @return int
     */
    private function getTextId(string $checkboxText, string $content, bool $isHtml): int
    {
        $connection = $this->getSalesConnection();
        $table = $this->getTable(self::TEXT_TABLE);
        $hash = hash('sha256', implode("\0", [$isHtml ? '1' : '0', $checkboxText, $content]));

        $select = $connection->select();
        $select->from($table, ['text_id']);
        $select->where('hash = ?', $hash);

        $textId = (int)$connection->fetchOne($select);

        if ($textId === 0) {
            $connection->insertOnDuplicate(
                $table,
                [
                    'hash' => $hash,
                    'checkbox_text' => $checkboxText,
                    'content' => $content,
                    'is_html' => $isHtml ? 1 : 0
                ],
                ['hash']
            );

            $textId = (int)$connection->fetchOne($select);
        }

        return $textId;
    }

    /**
     * Returns the connection of the tables.
     *
     * @return AdapterInterface
     */
    private function getSalesConnection(): AdapterInterface
    {
        return $this->_resources->getConnection('sales');
    }
}
