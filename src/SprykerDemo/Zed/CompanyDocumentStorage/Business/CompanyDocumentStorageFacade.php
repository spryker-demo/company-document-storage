<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace SprykerDemo\Zed\CompanyDocumentStorage\Business;

use Spryker\Zed\Kernel\Business\AbstractFacade;

/**
 * @method \SprykerDemo\Zed\CompanyDocumentStorage\Business\CompanyDocumentStorageBusinessFactory getFactory()
 */
class CompanyDocumentStorageFacade extends AbstractFacade implements CompanyDocumentStorageFacadeInterface
{
    /**
     * {@inheritDoc}
     *
     * @api
     *
     * @param array<\Generated\Shared\Transfer\EventEntityTransfer> $eventEntityTransfers
     * @param string $eventName
     *
     * @return void
     */
    public function writeCompanyDocumentsByFileEvents(array $eventEntityTransfers, string $eventName): void
    {
        $this->getFactory()
            ->createCompanyDocumentStorageWriter()
            ->writeCompanyDocumentsByFileEvents($eventEntityTransfers, $eventName);
    }

    /**
     * {@inheritDoc}
     *
     * @api
     *
     * @param array<\Generated\Shared\Transfer\EventEntityTransfer> $eventEntityTransfers
     *
     * @return void
     */
    public function deleteCompanyDocumentsByFileEvents(array $eventEntityTransfers): void
    {
        $this->getFactory()
            ->createCompanyDocumentStorageDeleter()
            ->deleteCompanyDocumentsByFileEvents($eventEntityTransfers);
    }
}
