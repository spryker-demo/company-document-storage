<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace SprykerDemo\Zed\CompanyDocumentStorage\Persistence;

use Generated\Shared\Transfer\CompanyDocumentStorageCollectionTransfer;
use Generated\Shared\Transfer\CompanyDocumentStorageCriteriaTransfer;
use Generated\Shared\Transfer\CompanyDocumentStorageTransfer;
use Generated\Shared\Transfer\FilterTransfer;
use Orm\Zed\Company\Persistence\Map\SpyCompanyTableMap;
use Orm\Zed\CompanyDocumentStorage\Persistence\Map\SpyCompanyDocumentStorageTableMap;
use Orm\Zed\CompanyDocumentStorage\Persistence\SpyCompanyDocumentStorageQuery;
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

    /**
     * @param \Generated\Shared\Transfer\CompanyDocumentStorageCriteriaTransfer $companyDocumentStorageCriteriaTransfer
     *
     * @return \Generated\Shared\Transfer\CompanyDocumentStorageCollectionTransfer
     */
    public function getCompanyDocumentStorageCollection(
        CompanyDocumentStorageCriteriaTransfer $companyDocumentStorageCriteriaTransfer
    ): CompanyDocumentStorageCollectionTransfer {
        $companyDocumentStorageQuery = $this->getFactory()->createCompanyDocumentStorageQuery();
        $companyDocumentStorageQuery = $this->applyCriteria(
            $companyDocumentStorageQuery,
            $companyDocumentStorageCriteriaTransfer,
        );

        $companyDocumentStorageEntities = $companyDocumentStorageQuery->find();

        return $this->getFactory()
            ->createCompanyDocumentStorageMapper()
            ->mapCompanyDocumentStorageEntitiesToCompanyDocumentStorageCollection(
                $companyDocumentStorageEntities,
                new CompanyDocumentStorageCollectionTransfer(),
            );
    }

    /**
     * @param \Orm\Zed\CompanyDocumentStorage\Persistence\SpyCompanyDocumentStorageQuery $companyDocumentStorageQuery
     * @param \Generated\Shared\Transfer\CompanyDocumentStorageCriteriaTransfer $companyDocumentStorageCriteriaTransfer
     *
     * @return \Orm\Zed\CompanyDocumentStorage\Persistence\SpyCompanyDocumentStorageQuery
     */
    protected function applyCriteria(
        SpyCompanyDocumentStorageQuery $companyDocumentStorageQuery,
        CompanyDocumentStorageCriteriaTransfer $companyDocumentStorageCriteriaTransfer
    ): SpyCompanyDocumentStorageQuery {
        if ($companyDocumentStorageCriteriaTransfer->getCompanyIds()) {
            $companyDocumentStorageQuery->filterByFkCompany_In(
                $companyDocumentStorageCriteriaTransfer->getCompanyIds(),
            );
        }

        if ($companyDocumentStorageCriteriaTransfer->getFilter()) {
            $this->applyFilter($companyDocumentStorageQuery, $companyDocumentStorageCriteriaTransfer->getFilter());
        }

        return $companyDocumentStorageQuery;
    }

    /**
     * @param \Orm\Zed\CompanyDocumentStorage\Persistence\SpyCompanyDocumentStorageQuery $companyDocumentStorageQuery
     * @param \Generated\Shared\Transfer\FilterTransfer $filterTransfer
     *
     * @return \Orm\Zed\CompanyDocumentStorage\Persistence\SpyCompanyDocumentStorageQuery
     */
    protected function applyFilter(
        SpyCompanyDocumentStorageQuery $companyDocumentStorageQuery,
        FilterTransfer $filterTransfer
    ): SpyCompanyDocumentStorageQuery {
        if ($filterTransfer->getOffset()) {
            $companyDocumentStorageQuery->offset($filterTransfer->getOffset());
        }

        if ($filterTransfer->getLimit()) {
            $companyDocumentStorageQuery->limit($filterTransfer->getLimit());
        }

        if ($filterTransfer->getOrderBy()) {
            $companyDocumentStorageQuery->orderBy(
                $filterTransfer->getOrderBy(),
                $filterTransfer->getOrderDirection() ?? Criteria::ASC,
            );
        }

        return $companyDocumentStorageQuery;
    }
}
