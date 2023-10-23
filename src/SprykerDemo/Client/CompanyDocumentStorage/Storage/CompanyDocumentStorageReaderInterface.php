<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace SprykerDemo\Client\CompanyDocumentStorage\Storage;

use Generated\Shared\Transfer\CompanyDocumentsCollectionTransfer;
use Generated\Shared\Transfer\CompanyDocumentStorageCriteriaTransfer;

interface CompanyDocumentStorageReaderInterface
{
    /**
     * @param \Generated\Shared\Transfer\CompanyDocumentStorageCriteriaTransfer $companyDocumentStorageCriteriaTransfer
     *
     * @return \Generated\Shared\Transfer\CompanyDocumentsCollectionTransfer
     */
    public function getCompanyDocuments(
        CompanyDocumentStorageCriteriaTransfer $companyDocumentStorageCriteriaTransfer
    ): CompanyDocumentsCollectionTransfer;
}
