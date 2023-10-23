<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace SprykerDemo\Zed\CompanyDocumentStorage\Persistence;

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
}
