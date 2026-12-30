<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CheckoutAgreement\Test\Unit\Model;

use Exception;
use Infrangible\CheckoutAgreement\Model\ResourceModel;
use Infrangible\CheckoutAgreement\Model\Selection;
use PHPUnit\Framework\TestCase;
use Psr\Log\LoggerInterface;

/**
 * Tests which agreements are remembered.
 */
class SelectionTest extends TestCase
{
    /**
     * Checks that only valid IDs are remembered, and that nothing selected is remembered as well.
     *
     * @return void
     * @throws Exception
     */
    public function testIds(): void
    {
        $this->remember(['3', 5, '3', 'x', '0', -1, null, ['7']], [3, 5]);
        $this->remember([], []);
    }

    /**
     * Checks that an error is logged and does not stop the order.
     *
     * @return void
     * @throws Exception
     */
    public function testError(): void
    {
        $resource = $this->createStub(ResourceModel\Selection::class);
        $resource->method('save')->willThrowException(new Exception('No connection'));

        $logging = $this->createMock(LoggerInterface::class);
        $logging->expects($this->once())->method('error');

        (new Selection($resource, $logging))->remember(1, [2]);
    }

    /**
     * Remembers agreements and checks which IDs are saved.
     *
     * @param array $agreementIds
     * @phpstan-param array<int, mixed> $agreementIds
     * @param int[] $expected
     *
     * @return void
     * @throws Exception
     */
    private function remember(array $agreementIds, array $expected): void
    {
        $resource = $this->createMock(ResourceModel\Selection::class);
        $resource->expects($this->once())->method('save')->with(1, $expected);

        (new Selection($resource, $this->createStub(LoggerInterface::class)))->remember(1, $agreementIds);
    }
}
