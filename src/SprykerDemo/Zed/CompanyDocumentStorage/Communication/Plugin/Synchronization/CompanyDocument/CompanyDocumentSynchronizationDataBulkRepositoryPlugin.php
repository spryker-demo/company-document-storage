<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace SprykerDemo\Zed\CompanyDocumentStorage\Communication\Plugin\Synchronization\CompanyDocument;

use Generated\Shared\Transfer\CompanyDocumentStorageCollectionTransfer;
use Generated\Shared\Transfer\CompanyDocumentStorageCriteriaTransfer;
use Generated\Shared\Transfer\FilterTransfer;
use Generated\Shared\Transfer\SynchronizationDataTransfer;
use Spryker\Zed\Kernel\Communication\AbstractPlugin;
use Spryker\Zed\SynchronizationExtension\Dependency\Plugin\SynchronizationDataBulkRepositoryPluginInterface;
use SprykerDemo\Shared\CompanyDocumentStorage\CompanyDocumentStorageConfig;

/**
 * @method \SprykerDemo\Zed\CompanyDocumentStorage\Persistence\CompanyDocumentStorageRepositoryInterface getRepository()
 * @method \SprykerDemo\Zed\CompanyDocumentStorage\CompanyDocumentStorageConfig getConfig()
 */
class CompanyDocumentSynchronizationDataBulkRepositoryPlugin extends AbstractPlugin implements SynchronizationDataBulkRepositoryPluginInterface
{
    /**
     * {@inheritDoc}
     *
     * @api
     *
     * @return string
     */
    public function getResourceName(): string
    {
        return CompanyDocumentStorageConfig::COMPANY_DOCUMENT_RESOURCE_NAME;
    }

    /**
     * {@inheritDoc}
     *
     * @api
     *
     * @return bool
     */
    public function hasStore(): bool
    {
        return false;
    }

    /**
     * {@inheritDoc}
     *
     * @api
     *
     * @param int $offset
     * @param int $limit
     * @param array<int> $ids
     *
     * @return array<\Generated\Shared\Transfer\SynchronizationDataTransfer>
     */
    public function getData(int $offset, int $limit, array $ids = []): array
    {
        $companyDocumentStorageCriteriaTransfer = (new CompanyDocumentStorageCriteriaTransfer())
            ->setFilter($this->createFilterTransfer($offset, $limit))
            ->setCompanyIds($ids);

        $companyDocumentStorageCollectionTransfer = $this->getRepository()
            ->getCompanyDocumentStorageCollection($companyDocumentStorageCriteriaTransfer);

        return $this->mapCompanyDocumentStorageCollectionToSynchronizationDataTransfers($companyDocumentStorageCollectionTransfer);
    }

    /**
     * {@inheritDoc}
     *
     * @api
     *
     * @return array<string, mixed>
     */
    public function getParams(): array
    {
        return [];
    }

    /**
     * {@inheritDoc}
     *
     * @api
     *
     * @return string
     */
    public function getQueueName(): string
    {
        return CompanyDocumentStorageConfig::SYNC_STORAGE_COMPANY_DOCUMENT_QUEUE;
    }

    /**
     * {@inheritDoc}
     *
     * @api
     *
     * @return string|null
     */
    public function getSynchronizationQueuePoolName(): ?string
    {
        return $this->getConfig()->getSynchronizationQueuePoolName();
    }

    /**
     * @param int $offset
     * @param int $limit
     *
     * @return \Generated\Shared\Transfer\FilterTransfer
     */
    protected function createFilterTransfer(int $offset, int $limit): FilterTransfer
    {
        return (new FilterTransfer())
            ->setOffset($offset)
            ->setLimit($limit);
    }

    /**
     * @param \Generated\Shared\Transfer\CompanyDocumentStorageCollectionTransfer $companyDocumentStorageCollectionTransfer
     *
     * @return array<\Generated\Shared\Transfer\SynchronizationDataTransfer>
     */
    protected function mapCompanyDocumentStorageCollectionToSynchronizationDataTransfers(
        CompanyDocumentStorageCollectionTransfer $companyDocumentStorageCollectionTransfer
    ): array {
        $synchronizationDataTransfers = [];

        foreach ($companyDocumentStorageCollectionTransfer->getCompanyDocumentStorages() as $companyDocumentStorageTransfer) {
            $synchronizationDataTransfers[] = (new SynchronizationDataTransfer())
                ->fromArray($companyDocumentStorageTransfer->toArray(), true);
        }

        return $synchronizationDataTransfers;
    }
}
