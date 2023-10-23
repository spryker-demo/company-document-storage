<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace SprykerDemo\Client\CompanyDocumentStorage;

use Generated\Shared\Transfer\CompanyDocumentsCollectionTransfer;
use Generated\Shared\Transfer\CompanyDocumentStorageCriteriaTransfer;
use Spryker\Client\Kernel\AbstractClient;

/**
 * @method \SprykerDemo\Client\CompanyDocumentStorage\CompanyDocumentStorageFactory getFactory()
 */
class CompanyDocumentStorageClient extends AbstractClient implements CompanyDocumentStorageClientInterface
{
    /**
     * {@inheritDoc}
     *
     * @api
     *
     * @param \Generated\Shared\Transfer\CompanyDocumentStorageCriteriaTransfer $companyDocumentStorageCriteriaTransfer
     *
     * @return \Generated\Shared\Transfer\CompanyDocumentsCollectionTransfer
     */
    public function getCompanyDocuments(
        CompanyDocumentStorageCriteriaTransfer $companyDocumentStorageCriteriaTransfer
    ): CompanyDocumentsCollectionTransfer {
        return $this->getFactory()
            ->createCompanyDocumentStorageReader()
            ->getCompanyDocuments($companyDocumentStorageCriteriaTransfer);
    }
}
