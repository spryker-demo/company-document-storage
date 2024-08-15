<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace SprykerDemo\Zed\CompanyDocumentStorage\Business\Writer;

use Generated\Shared\Transfer\CompanyDocumentStorageDataTransfer;
use Generated\Shared\Transfer\CompanyDocumentStorageTransfer;
use Generated\Shared\Transfer\LocaleTransfer;
use Spryker\Zed\EventBehavior\Business\EventBehaviorFacadeInterface;
use Spryker\Zed\Kernel\Persistence\EntityManager\TransactionTrait;
use Spryker\Zed\Locale\Business\LocaleFacadeInterface;
use SprykerDemo\Zed\CompanyDocument\Business\CompanyDocumentFacadeInterface;
use SprykerDemo\Zed\CompanyDocumentStorage\CompanyDocumentStorageConfig;
use SprykerDemo\Zed\CompanyDocumentStorage\Persistence\CompanyDocumentStorageEntityManagerInterface;
use SprykerDemo\Zed\CompanyDocumentStorage\Persistence\CompanyDocumentStorageRepositoryInterface;

class CompanyDocumentStorageWriter implements CompanyDocumentStorageWriterInterface
{
    use TransactionTrait;

    /**
     * @var string
     */
    protected const KEY_DELIMITER = '_';

    /**
     * @uses \Orm\Zed\FileManager\Persistence\Map\SpyFileLocalizedAttributesTableMap::COL_FK_FILE
     *
     * @var string
     */
    protected const COLUMN_FILE_LOCALIZED_ATTRIBUTES_FK_FILE = 'spy_file_localized_attributes.fk_file';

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
     * @var \SprykerDemo\Zed\CompanyDocument\Business\CompanyDocumentFacadeInterface
     */
    protected CompanyDocumentFacadeInterface $companyDocumentFacade;

    /**
     * @var \Spryker\Zed\Locale\Business\LocaleFacadeInterface
     */
    protected LocaleFacadeInterface $localeFacade;

    /**
     * @var \SprykerDemo\Zed\CompanyDocumentStorage\CompanyDocumentStorageConfig
     */
    protected CompanyDocumentStorageConfig $companyDocumentStorageConfig;

    /**
     * @param \Spryker\Zed\EventBehavior\Business\EventBehaviorFacadeInterface $eventBehaviorFacade
     * @param \SprykerDemo\Zed\CompanyDocumentStorage\Persistence\CompanyDocumentStorageRepositoryInterface $companyDocumentStorageRepository
     * @param \SprykerDemo\Zed\CompanyDocumentStorage\Persistence\CompanyDocumentStorageEntityManagerInterface $companyDocumentStorageEntityManager
     * @param \SprykerDemo\Zed\CompanyDocument\Business\CompanyDocumentFacadeInterface $companyDocumentFacade
     * @param \Spryker\Zed\Locale\Business\LocaleFacadeInterface $localeFacade
     * @param \SprykerDemo\Zed\CompanyDocumentStorage\CompanyDocumentStorageConfig $companyDocumentStorageConfig
     */
    public function __construct(
        EventBehaviorFacadeInterface $eventBehaviorFacade,
        CompanyDocumentStorageRepositoryInterface $companyDocumentStorageRepository,
        CompanyDocumentStorageEntityManagerInterface $companyDocumentStorageEntityManager,
        CompanyDocumentFacadeInterface $companyDocumentFacade,
        LocaleFacadeInterface $localeFacade,
        CompanyDocumentStorageConfig $companyDocumentStorageConfig
    ) {
        $this->eventBehaviorFacade = $eventBehaviorFacade;
        $this->companyDocumentStorageRepository = $companyDocumentStorageRepository;
        $this->companyDocumentStorageEntityManager = $companyDocumentStorageEntityManager;
        $this->localeFacade = $localeFacade;
        $this->companyDocumentFacade = $companyDocumentFacade;
        $this->companyDocumentStorageConfig = $companyDocumentStorageConfig;
    }

    /**
     * @param array<\Generated\Shared\Transfer\EventEntityTransfer> $eventEntityTransfers
     * @param string $eventName
     *
     * @return bool
     */
    public function writeCompanyDocumentsByFileEvents(array $eventEntityTransfers, string $eventName): bool
    {
        $companyDocumentIds = $this->getCompanyDocumentIdsByEventName($eventEntityTransfers, $eventName);
        $companyDocumentIdsGroupedByCompanyId = $this->getCompanyDocumentIdsGroupedByCompanyId($companyDocumentIds);
        $companyDocumentStorageTransfers = $this->getCompanyDocumentStorages($companyDocumentIdsGroupedByCompanyId);

        return $this->getTransactionHandler()->handleTransaction(function () use ($companyDocumentIdsGroupedByCompanyId, $companyDocumentStorageTransfers) {
            return $this->executePublishTransaction($companyDocumentIdsGroupedByCompanyId, $companyDocumentStorageTransfers);
        });
    }

    /**
     * @param array<int> $companyDocumentIds
     *
     * @return array<int, array<int>>
     */
    protected function getCompanyDocumentIdsGroupedByCompanyId(array $companyDocumentIds): array
    {
        $companyDocumentIdsGroupedByCompanyId = [];
        $companyDocumentsCollectionTransfer = $this->companyDocumentFacade->getCompanyDocumentsCollectionByCompanyDocumentIds($companyDocumentIds);

        foreach ($companyDocumentsCollectionTransfer->getDocuments() as $companyDocumentTransfer) {
            $companyDocumentIdsGroupedByCompanyId[$companyDocumentTransfer->getIdCompanyOrFail()][] = $companyDocumentTransfer->getIdFileOrFail();
        }

        return $companyDocumentIdsGroupedByCompanyId;
    }

    /**
     * @param array<int, array<int>> $companyDocumentIdsGroupedByCompanyId
     *
     * @return array<string, \Generated\Shared\Transfer\CompanyDocumentStorageTransfer>
     */
    protected function getCompanyDocumentStorages(array $companyDocumentIdsGroupedByCompanyId): array
    {
        $companyIds = array_keys($companyDocumentIdsGroupedByCompanyId);

        if (!$companyIds) {
            return [];
        }

        return $this->companyDocumentStorageRepository->findCompanyDocumentStoragesByCompanyIds($companyIds);
    }

    /**
     * @param array<int, array<int>> $companyDocumentIdsGroupedByCompanyId
     * @param array<string, \Generated\Shared\Transfer\CompanyDocumentStorageTransfer> $companyDocumentStorageTransfers
     *
     * @return bool
     */
    protected function executePublishTransaction(array $companyDocumentIdsGroupedByCompanyId, array $companyDocumentStorageTransfers): bool
    {
        $availableLocales = $this->localeFacade->getLocaleCollection();

        foreach ($availableLocales as $locale) {
            $this->storeData($companyDocumentIdsGroupedByCompanyId, $companyDocumentStorageTransfers, $locale);
        }

        return true;
    }

    /**
     * @param array<int, array<int>> $companyDocumentIdsGroupedByCompanyId
     * @param array<string, \Generated\Shared\Transfer\CompanyDocumentStorageTransfer> $companyDocumentStorageTransfers
     * @param \Generated\Shared\Transfer\LocaleTransfer $localeTransfer
     *
     * @return void
     */
    protected function storeData(array $companyDocumentIdsGroupedByCompanyId, array $companyDocumentStorageTransfers, LocaleTransfer $localeTransfer): void
    {
        foreach ($companyDocumentIdsGroupedByCompanyId as $companyId => $fileIds) {
            $key = $companyId . static::KEY_DELIMITER . $localeTransfer->getLocaleName();

            if (empty($companyDocumentStorageTransfers[$key])) {
                $this->createCompanyDocumentStorage($companyId, $fileIds, $localeTransfer);

                continue;
            }

            $this->updateCompanyDocumentStorage($fileIds, $companyDocumentStorageTransfers[$key]);
        }
    }

    /**
     * @param int $companyId
     * @param array<int> $companyDocumentIds
     * @param \Generated\Shared\Transfer\LocaleTransfer $localeTransfer
     *
     * @return void
     */
    protected function createCompanyDocumentStorage(int $companyId, array $companyDocumentIds, LocaleTransfer $localeTransfer): void
    {
        $companyDocumentStorageTransfer = new CompanyDocumentStorageTransfer();
        $companyDocumentStorageTransfer->setLocale($localeTransfer->getLocaleName());
        $companyDocumentStorageTransfer->setFkCompany($companyId);
        $companyDocumentStorageTransfer->setData((new CompanyDocumentStorageDataTransfer())->setFileIds($companyDocumentIds));

        $this->companyDocumentStorageEntityManager->saveCompanyDocumentStorage($companyDocumentStorageTransfer);
    }

    /**
     * @param array<int> $companyDocumentIds
     * @param \Generated\Shared\Transfer\CompanyDocumentStorageTransfer $companyDocumentStorageTransfer
     *
     * @return void
     */
    protected function updateCompanyDocumentStorage(array $companyDocumentIds, CompanyDocumentStorageTransfer $companyDocumentStorageTransfer): void
    {
        $companyDocumentStorageFileIds = array_unique(
            array_merge($companyDocumentStorageTransfer->getDataOrFail()->getFileIds(), $companyDocumentIds),
        );
        $companyDocumentStorageTransfer->getDataOrFail()->setFileIds(array_values($companyDocumentStorageFileIds));

        $this->companyDocumentStorageEntityManager->saveCompanyDocumentStorage($companyDocumentStorageTransfer);
    }

    /**
     * @param array<\Generated\Shared\Transfer\EventEntityTransfer> $eventEntityTransfers
     * @param string $eventName
     *
     * @return array<int>
     */
    protected function getCompanyDocumentIdsByEventName(array $eventEntityTransfers, string $eventName): array
    {
        $fileLocalizedAttributeEventNames = $this->companyDocumentStorageConfig->getFileLocalizedAttributeEventNames();

        if (in_array($eventName, $fileLocalizedAttributeEventNames)) {
            return $this->eventBehaviorFacade->getEventTransferForeignKeys(
                $eventEntityTransfers,
                static::COLUMN_FILE_LOCALIZED_ATTRIBUTES_FK_FILE,
            );
        }

        return $this->eventBehaviorFacade->getEventTransferIds($eventEntityTransfers);
    }
}
