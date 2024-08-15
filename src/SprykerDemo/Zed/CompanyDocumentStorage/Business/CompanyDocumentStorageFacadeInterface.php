<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace SprykerDemo\Zed\CompanyDocumentStorage\Business;

interface CompanyDocumentStorageFacadeInterface
{
    /**
     * Specification:
     *  - Queries all company document keys with the given $eventTransfer.
     *  - Stores data as json encoded to storage table.
     *  - Sends a copy of data to queue based on module config.
     *
     * @api
     *
     * @param array<\Generated\Shared\Transfer\EventEntityTransfer> $eventEntityTransfers
     * @param string $eventName
     *
     * @return void
     */
    public function writeCompanyDocumentsByFileEvents(array $eventEntityTransfers, string $eventName): void;

    /**
     * Specification:
     *  - Finds and deletes company document entities with the given $eventTransfer.
     *  - Sends delete message to queue based on module config.
     *
     * @api
     *
     * @param array<\Generated\Shared\Transfer\EventEntityTransfer> $eventEntityTransfers
     *
     * @return void
     */
    public function deleteCompanyDocumentsByFileEvents(array $eventEntityTransfers): void;
}
