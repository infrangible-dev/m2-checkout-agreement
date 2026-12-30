<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CheckoutAgreement\Traits;

/**
 * The settings of the page with the agreements.
 */
trait Consent
{
    /**
     * Returns the key of the module.
     *
     * @return string
     */
    protected function getModuleKey(): string
    {
        return 'Infrangible_CheckoutAgreement';
    }

    /**
     * Returns the key of the ACL resource.
     *
     * @return string
     */
    protected function getResourceKey(): string
    {
        return 'consents';
    }

    /**
     * Returns the key of the menu entry.
     *
     * @return string
     */
    protected function getMenuKey(): string
    {
        return 'consents';
    }

    /**
     * Returns the title of the page.
     *
     * @return string
     */
    protected function getTitle(): string
    {
        return __('Checkout Agreements')->render();
    }

    /**
     * Returns the name of the model.
     *
     * @return string
     */
    protected function getObjectName(): string
    {
        return 'Consent';
    }

    /**
     * Returns the name of the request parameter with the ID of an agreement.
     *
     * @return string|null
     */
    protected function getObjectField(): ?string
    {
        return 'consent_id';
    }

    /**
     * Agreements only come from the checkout.
     *
     * @return bool
     */
    protected function allowAdd(): bool
    {
        return false;
    }

    /**
     * Agreements cannot be changed, as they are a proof.
     *
     * @return bool
     */
    protected function allowEdit(): bool
    {
        return false;
    }

    /**
     * Agreements can be exported.
     *
     * @return bool
     */
    protected function allowExport(): bool
    {
        return true;
    }

    /**
     * Agreements have no page of their own, as the page of the order shows them.
     *
     * @return bool
     */
    protected function allowView(): bool
    {
        return false;
    }

    /**
     * Agreements are only deleted together with the order.
     *
     * @return bool
     */
    protected function allowDelete(): bool
    {
        return false;
    }

    /**
     * Returns the message for an agreement that does not exist.
     *
     * @return string
     */
    protected function getObjectNotFoundMessage(): string
    {
        return __('The agreement does not exist anymore.')->render();
    }
}
