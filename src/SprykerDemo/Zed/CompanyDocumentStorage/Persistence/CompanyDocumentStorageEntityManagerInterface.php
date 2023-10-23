<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace SprykerDemo\Zed\CompanyDocumentStorage\Persistence;

use Generated\Shared\Transfer\CompanyDocumentStorageTransfer;

/**
 * @method \SprykerDemo\Zed\CompanyDocumentStorage\Persistence\CompanyDocumentStoragePersistenceFactory getFactory()
 */
interface CompanyDocumentStorageEntityManagerInterface
{
    /**
     * @param \Generated\Shared\Transfer\CompanyDocumentStorageTransfer $companyDocumentStorageTransfer
     *
     * @return void
     */
    public function saveCompanyDocumentStorage(CompanyDocumentStorageTransfer $companyDocumentStorageTransfer): void;

    /**
     * @param \Generated\Shared\Transfer\CompanyDocumentStorageTransfer $companyDocumentStorageTransfer
     *
     * @return bool
     */
    public function deleteCompanyDocumentStorage(CompanyDocumentStorageTransfer $companyDocumentStorageTransfer): bool;
}
