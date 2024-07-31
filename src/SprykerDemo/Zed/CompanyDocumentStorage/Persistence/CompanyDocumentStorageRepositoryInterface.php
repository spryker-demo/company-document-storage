<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace SprykerDemo\Zed\CompanyDocumentStorage\Persistence;

use Generated\Shared\Transfer\CompanyDocumentStorageCollectionTransfer;
use Generated\Shared\Transfer\CompanyDocumentStorageCriteriaTransfer;

interface CompanyDocumentStorageRepositoryInterface
{
    /**
     * @param array<int> $directoryIds
     *
     * @return array<\Generated\Shared\Transfer\CompanyDocumentStorageTransfer>
     */
    public function findCompanyDocumentStoragesByDirectoryIds(array $directoryIds): array;

    /**
     * @param array<int> $companyIds
     *
     * @return array<\Generated\Shared\Transfer\CompanyDocumentStorageTransfer>
     */
    public function findCompanyDocumentStoragesByCompanyIds(array $companyIds): array;

    /**
     * @param \Generated\Shared\Transfer\CompanyDocumentStorageCriteriaTransfer $companyDocumentStorageCriteriaTransfer
     *
     * @return \Generated\Shared\Transfer\CompanyDocumentStorageCollectionTransfer
     */
    public function getCompanyDocumentStorageCollection(
        CompanyDocumentStorageCriteriaTransfer $companyDocumentStorageCriteriaTransfer
    ): CompanyDocumentStorageCollectionTransfer;
}
