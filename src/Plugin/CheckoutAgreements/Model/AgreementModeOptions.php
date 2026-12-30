<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CheckoutAgreement\Plugin\CheckoutAgreements\Model;

use Infrangible\CheckoutAgreement\Model\AgreementMode;

/**
 * Adds the value "Optionally" to the field "Applied" of the agreements.
 */
class AgreementModeOptions
{
    /**
     * Adds the option.
     *
     * @param \Magento\CheckoutAgreements\Model\AgreementModeOptions $subject
     * @param array $result
     * @phpstan-param array<int, mixed> $result
     *
     * @return array
     * @phpstan-return array<int, mixed>
     *
     * @noinspection PhpUnusedParameterInspection
     */
    public function afterGetOptionsArray(
        \Magento\CheckoutAgreements\Model\AgreementModeOptions $subject,
        array $result
    ): array {
        $result[ AgreementMode::OPTIONAL ] = __('Optionally');

        return $result;
    }
}
