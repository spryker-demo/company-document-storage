<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace SprykerDemo\Zed\CompanyDocumentStorage\Persistence;

use Generated\Shared\Transfer\CompanyDocumentStorageTransfer;
use Spryker\Zed\Kernel\Persistence\AbstractEntityManager;

/**
 * @method \SprykerDemo\Zed\CompanyDocumentStorage\Persistence\CompanyDocumentStoragePersistenceFactory getFactory()
 */
class CompanyDocumentStorageEntityManager extends AbstractEntityManager implements CompanyDocumentStorageEntityManagerInterface
{
    /**
     * @param \Generated\Shared\Transfer\CompanyDocumentStorageTransfer $companyDocumentStorageTransfer
     *
     * @return void
     */
    public function saveCompanyDocumentStorage(CompanyDocumentStorageTransfer $companyDocumentStorageTransfer): void
    {
        $companyDocumentStorageEntity = $this->getFactory()
            ->createCompanyDocumentStorageQuery()
            ->filterByIdCompanyDocumentStorage($companyDocumentStorageTransfer->getIdCompanyDocumentStorage())
            ->findOneOrCreate();

        $companyDocumentStorageEntity = $this->getFactory()
            ->createCompanyDocumentStorageMapper()
            ->mapCompanyDocumentStorageTransferToEntity($companyDocumentStorageTransfer, $companyDocumentStorageEntity);

        $companyDocumentStorageEntity->save();
    }

    /**
     * @param \Generated\Shared\Transfer\CompanyDocumentStorageTransfer $companyDocumentStorageTransfer
     *
     * @return bool
     */
    public function deleteCompanyDocumentStorage(CompanyDocumentStorageTransfer $companyDocumentStorageTransfer): bool
    {
        $companyDocumentStorageEntity = $this->getFactory()
            ->createCompanyDocumentStorageQuery()
            ->filterByIdCompanyDocumentStorage($companyDocumentStorageTransfer->getIdCompanyDocumentStorage())
            ->findOne();

        if ($companyDocumentStorageEntity === null) {
            return false;
        }

        $companyDocumentStorageEntity->delete();

        return true;
    }
}
