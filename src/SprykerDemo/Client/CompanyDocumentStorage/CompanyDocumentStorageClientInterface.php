<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace SprykerDemo\Client\CompanyDocumentStorage;

use Generated\Shared\Transfer\CompanyDocumentsCollectionTransfer;
use Generated\Shared\Transfer\CompanyDocumentStorageCriteriaTransfer;

/**
 * @method \SprykerDemo\Client\CompanyDocumentStorage\CompanyDocumentStorageFactory getFactory()
 */
interface CompanyDocumentStorageClientInterface
{
    /**
     * Specification:
     * - Finds company documents data in the key-value storage by CompanyDocumentStorageCriteriaTransfer.
     * - Returns CompanyDocumentsCollectionTransfer filled with results.
     *
     * @api
     *
     * @param \Generated\Shared\Transfer\CompanyDocumentStorageCriteriaTransfer $companyDocumentStorageCriteriaTransfer
     *
     * @return \Generated\Shared\Transfer\CompanyDocumentsCollectionTransfer
     */
    public function getCompanyDocuments(
        CompanyDocumentStorageCriteriaTransfer $companyDocumentStorageCriteriaTransfer
    ): CompanyDocumentsCollectionTransfer;
}
