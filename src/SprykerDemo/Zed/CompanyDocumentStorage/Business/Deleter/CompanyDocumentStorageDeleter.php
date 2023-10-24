<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace SprykerDemo\Zed\CompanyDocumentStorage\Business\Deleter;

use Spryker\Zed\EventBehavior\Business\EventBehaviorFacadeInterface;
use Spryker\Zed\Kernel\Persistence\EntityManager\TransactionTrait;
use SprykerDemo\Zed\CompanyDocumentStorage\Persistence\CompanyDocumentStorageEntityManagerInterface;
use SprykerDemo\Zed\CompanyDocumentStorage\Persistence\CompanyDocumentStorageRepositoryInterface;

class CompanyDocumentStorageDeleter implements CompanyDocumentStorageDeleterInterface
{
    use TransactionTrait;

    /**
     * @uses \Orm\Zed\FileManager\Persistence\Map\SpyFileTableMap::COL_FK_FILE_DIRECTORY
     *
     * @var string
     */
    protected const COL_FK_FILE_DIRECTORY_KEY = 'spy_file.fk_file_directory';

    /**
     * @var \Spryker\Zed\EventBehavior\Business\EventBehaviorFacadeInterface
     */
    protected EventBehaviorFacadeInterface $eventBehaviorFacade;

    /**
     * @var \SprykerDemo\Zed\CompanyDocumentStorage\Persistence\CompanyDocumentStorageRepositoryInterface
     */
    protected CompanyDocumentStorageRepositoryInterface $companyDocumentStorageRepository;

    /**
     * @var \SprykerDemo\Zed\CompanyDocumentStorage\Persistence\CompanyDocumentStorageEntityManagerInterface
     */
    protected CompanyDocumentStorageEntityManagerInterface $companyDocumentStorageEntityManager;

    /**
     * @param \Spryker\Zed\EventBehavior\Business\EventBehaviorFacadeInterface $eventBehaviorFacade
     * @param \SprykerDemo\Zed\CompanyDocumentStorage\Persistence\CompanyDocumentStorageRepositoryInterface $companyDocumentStorageRepository
     * @param \SprykerDemo\Zed\CompanyDocumentStorage\Persistence\CompanyDocumentStorageEntityManagerInterface $companyDocumentStorageEntityManager
     */
    public function __construct(
        EventBehaviorFacadeInterface $eventBehaviorFacade,
        CompanyDocumentStorageRepositoryInterface $companyDocumentStorageRepository,
        CompanyDocumentStorageEntityManagerInterface $companyDocumentStorageEntityManager
    ) {
        $this->companyDocumentStorageRepository = $companyDocumentStorageRepository;
        $this->companyDocumentStorageEntityManager = $companyDocumentStorageEntityManager;
        $this->eventBehaviorFacade = $eventBehaviorFacade;
    }

    /**
     * @param array<\Generated\Shared\Transfer\EventEntityTransfer> $eventEntityTransfers
     *
     * @return bool
     */
    public function deleteCompanyDocumentsByFileEvents(array $eventEntityTransfers): bool
    {
        $fileIdsToUnpublish = $this->eventBehaviorFacade->getEventTransferIds($eventEntityTransfers);
        $directoryIds = $this->eventBehaviorFacade->getEventTransferForeignKeys($eventEntityTransfers, static::COL_FK_FILE_DIRECTORY_KEY);
        $companyDocumentStorageTransfers = $this->companyDocumentStorageRepository
            ->findCompanyDocumentStoragesByDirectoryIds($directoryIds);

        return $this->getTransactionHandler()->handleTransaction(function () use ($fileIdsToUnpublish, $companyDocumentStorageTransfers) {
            return $this->executeUnpublishTransaction($fileIdsToUnpublish, $companyDocumentStorageTransfers);
        });
    }

    /**
     * @param array<int> $fileIdsToUnpublish
     * @param array<\Generated\Shared\Transfer\CompanyDocumentStorageTransfer> $companyDocumentStorageTransfers
     *
     * @return bool
     */
    protected function executeUnpublishTransaction(array $fileIdsToUnpublish, array $companyDocumentStorageTransfers): bool
    {
        foreach ($companyDocumentStorageTransfers as $companyDocumentStorageTransfer) {
            $updatedFileIds = array_diff(
                $companyDocumentStorageTransfer->getDataOrFail()->getFileIds(),
                $fileIdsToUnpublish,
            );

            if (count($updatedFileIds)) {
                $companyDocumentStorageTransfer->getDataOrFail()->setFileIds(array_values($updatedFileIds));
                $this->companyDocumentStorageEntityManager->saveCompanyDocumentStorage($companyDocumentStorageTransfer);

                continue;
            }

            $this->companyDocumentStorageEntityManager->deleteCompanyDocumentStorage($companyDocumentStorageTransfer);
        }

        return true;
    }
}
