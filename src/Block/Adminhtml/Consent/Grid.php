<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CheckoutAgreement\Block\Adminhtml\Consent;

use Exception;
use Infrangible\CheckoutAgreement\Block\Adminhtml\Consent\Grid\OrderNumber;
use Magento\Framework\Data\Collection\AbstractDb;
use Magento\Framework\DataObject;
use Magento\Framework\Exception\FileSystemException;

/**
 * The agreements of the orders.
 */
class Grid extends \Infrangible\BackendWidget\Block\Grid
{
    /**
     * Sorts the newest agreements first.
     *
     * @return void
     * @throws FileSystemException
     */
    public function _construct(): void
    {
        parent::_construct();

        $this->setDefaultSort('consent_id');
        $this->setDefaultDir('DESC');
    }

    /**
     * Shows all agreements.
     *
     * @param AbstractDb $collection
     *
     * @return void
     */
    // phpcs:ignore Magento2.CodeAnalysis.EmptyBlock -- all agreements
    protected function prepareCollection(AbstractDb $collection): void
    {
    }

    /**
     * Adds the columns.
     *
     * @return void
     * @throws Exception
     */
    protected function prepareFields(): void
    {
        $this->addNumberColumn('consent_id', __('ID')->render());
        $this->addDatetimeColumn('created_at', __('Time')->render());
        $this->addStoreStructureColumn('store_id');
        $this->addTextColumn('order_number', __('Order')->render());
        $this->addTextColumn('email', __('Email')->render());
        $this->addTextColumn('name', __('Agreement')->render());
        $this->addYesNoColumn('is_agreed', __('Agreed')->render());

        $column = $this->getColumn('order_number');

        if ($column instanceof DataObject) {
            $column->setData('renderer', OrderNumber::class);
        }
    }

    /**
     * Returns the columns that are hidden by default: none.
     *
     * @return string[]
     */
    protected function getHiddenFieldNames(): array
    {
        return [];
    }
}
