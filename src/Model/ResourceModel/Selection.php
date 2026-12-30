<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CheckoutAgreement\Model\ResourceModel;

use Magento\Framework\App\ResourceConnection;

/**
 * The selected agreements of the carts.
 */
class Selection
{
    private const TABLE = 'infrangible_checkoutagreement_quote';

    /**
     * @param ResourceConnection $resourceConnection
     */
    public function __construct(protected ResourceConnection $resourceConnection)
    {
    }

    /**
     * Saves the selected agreements of a cart.
     *
     * @param int $quoteId
     * @param int[] $agreementIds
     *
     * @return void
     */
    public function save(int $quoteId, array $agreementIds): void
    {
        $this->resourceConnection->getConnection('checkout')->insertOnDuplicate(
            $this->getTable(),
            ['quote_id' => $quoteId, 'agreement_ids' => implode(',', $agreementIds)],
            ['agreement_ids']
        );
    }

    /**
     * Returns the selected agreements of a cart, or null if the customer did not see any agreements.
     *
     * @param int $quoteId
     *
     * @return int[]|null
     */
    public function getAgreementIds(int $quoteId): ?array
    {
        $connection = $this->resourceConnection->getConnection('checkout');

        $select = $connection->select();
        $select->from($this->getTable(), ['agreement_ids']);
        $select->where('quote_id = ?', $quoteId);

        $value = $connection->fetchOne($select);

        if (! is_string($value)) {
            return null;
        }

        return $value === '' ? [] : array_map(static fn (string $id): int => (int)$id, explode(',', $value));
    }

    /**
     * Returns the full name of the table.
     *
     * @return string
     */
    private function getTable(): string
    {
        return $this->resourceConnection->getTableName(self::TABLE, 'checkout');
    }
}
