<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace SprykerDemo\Zed\CompanyDocumentStorage\Persistence;

use Generated\Shared\Transfer\CompanyDocumentStorageTransfer;
use Orm\Zed\Company\Persistence\Map\SpyCompanyTableMap;
use Orm\Zed\CompanyDocumentStorage\Persistence\Map\SpyCompanyDocumentStorageTableMap;
use Orm\Zed\FileManager\Persistence\Map\SpyFileDirectoryTableMap;
use Propel\Runtime\ActiveQuery\Criteria;
use Spryker\Zed\Kernel\Persistence\AbstractRepository;

/**
 * @method \SprykerDemo\Zed\CompanyDocumentStorage\Persistence\CompanyDocumentStoragePersistenceFactory getFactory()
 */
class CompanyDocumentStorageRepository extends AbstractRepository implements CompanyDocumentStorageRepositoryInterface
{
    /**
     * @module FileManager
     * @module Company
     *
     * @param array<int> $directoryIds
     *
     * @return array<\Generated\Shared\Transfer\CompanyDocumentStorageTransfer>
     */
    public function findCompanyDocumentStoragesByDirectoryIds(array $directoryIds): array
    {
        $companyDocumentStorageTransfers = [];
        $mapper = $this->getFactory()->createCompanyDocumentStorageMapper();
        $query = $this->getFactory()
            ->createCompanyDocumentStorageQuery()
            ->addJoin(SpyCompanyDocumentStorageTableMap::COL_FK_COMPANY, SpyCompanyTableMap::COL_ID_COMPANY, Criteria::INNER_JOIN)
            ->addJoin(SpyCompanyTableMap::COL_NAME, SpyFileDirectoryTableMap::COL_NAME, Criteria::INNER_JOIN)
            ->add(SpyFileDirectoryTableMap::COL_ID_FILE_DIRECTORY, $directoryIds, Criteria::IN);

        $companyDocumentStorageEntities = $query->find();

        foreach ($companyDocumentStorageEntities as $companyDocumentStorageEntity) {
            $companyDocumentStorageTransfers[] = $mapper->mapCompanyDocumentStorageEntityToTransfer(
                $companyDocumentStorageEntity,
                new CompanyDocumentStorageTransfer(),
            );
        }

        return $companyDocumentStorageTransfers;
    }

    /**
     * @param array<int> $companyIds
     *
     * @return array<\Generated\Shared\Transfer\CompanyDocumentStorageTransfer>
     */
    public function findCompanyDocumentStoragesByCompanyIds(array $companyIds): array
    {
        $companyDocumentStorageTransfers = [];
        $mapper = $this->getFactory()->createCompanyDocumentStorageMapper();
        $storageCompositeKey = $this->getFactory()->getConfig()->getStorageCompositeKey();
        $query = $this->getFactory()
            ->createCompanyDocumentStorageQuery()
            ->filterByFkCompany_In($companyIds)
            ->withColumn(
                'CONCAT(' . SpyCompanyDocumentStorageTableMap::COL_FK_COMPANY . ", '_', " . SpyCompanyDocumentStorageTableMap::COL_LOCALE . ')',
                $storageCompositeKey,
            );

        /** @var \Propel\Runtime\Collection\ObjectCollection $companyDocumentStorageEntityCollection */
        $companyDocumentStorageEntityCollection = $query->find();

        $companyDocumentStorageEntities = $companyDocumentStorageEntityCollection->toKeyIndex($storageCompositeKey);

        foreach ($companyDocumentStorageEntities as $compositeKey => $companyDocumentStorageEntity) {
            $companyDocumentStorageTransfers[$compositeKey] = $mapper->mapCompanyDocumentStorageEntityToTransfer(
                $companyDocumentStorageEntity,
                new CompanyDocumentStorageTransfer(),
            );
        }

        return $companyDocumentStorageTransfers;
    }
}
