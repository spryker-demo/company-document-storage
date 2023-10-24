<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace SprykerDemo\Zed\CompanyDocumentStorage\Persistence\Propel\Mapper;

use Generated\Shared\Transfer\CompanyDocumentStorageTransfer;
use Orm\Zed\CompanyDocumentStorage\Persistence\SpyCompanyDocumentStorage;

class CompanyDocumentStorageMapper
{
    /**
     * @param \Orm\Zed\CompanyDocumentStorage\Persistence\SpyCompanyDocumentStorage $companyDocumentStorageEntity
     * @param \Generated\Shared\Transfer\CompanyDocumentStorageTransfer $companyDocumentStorageTransfer
     *
     * @return \Generated\Shared\Transfer\CompanyDocumentStorageTransfer
     */
    public function mapCompanyDocumentStorageEntityToTransfer(
        SpyCompanyDocumentStorage $companyDocumentStorageEntity,
        CompanyDocumentStorageTransfer $companyDocumentStorageTransfer
    ): CompanyDocumentStorageTransfer {
        return $companyDocumentStorageTransfer->fromArray(
            $companyDocumentStorageEntity->toArray(),
            true,
        );
    }

    /**
     * @param \Generated\Shared\Transfer\CompanyDocumentStorageTransfer $companyDocumentStorageTransfer
     * @param \Orm\Zed\CompanyDocumentStorage\Persistence\SpyCompanyDocumentStorage $spyCompanyDocumentStorageEntity
     *
     * @return \Orm\Zed\CompanyDocumentStorage\Persistence\SpyCompanyDocumentStorage
     */
    public function mapCompanyDocumentStorageTransferToEntity(
        CompanyDocumentStorageTransfer $companyDocumentStorageTransfer,
        SpyCompanyDocumentStorage $spyCompanyDocumentStorageEntity
    ): SpyCompanyDocumentStorage {
        $spyCompanyDocumentStorageEntity->fromArray($companyDocumentStorageTransfer->toArray());
        $companyDocumentStorageDataTransfer = $companyDocumentStorageTransfer->getData();
        $data = $companyDocumentStorageDataTransfer !== null ? $companyDocumentStorageDataTransfer->toArray() : [];
        $spyCompanyDocumentStorageEntity->setData($data);

        return $spyCompanyDocumentStorageEntity;
    }
}
