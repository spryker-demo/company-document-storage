<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace SprykerDemo\Client\CompanyDocumentStorage\Storage;

use Generated\Shared\Transfer\CompanyDocumentsCollectionTransfer;
use Generated\Shared\Transfer\CompanyDocumentStorageCriteriaTransfer;
use Generated\Shared\Transfer\CompanyDocumentStorageDataTransfer;
use Generated\Shared\Transfer\CompanyDocumentTransfer;
use Generated\Shared\Transfer\FileStorageDataTransfer;
use Generated\Shared\Transfer\SynchronizationDataTransfer;
use Spryker\Client\Storage\StorageClientInterface;
use Spryker\Service\Synchronization\SynchronizationServiceInterface;
use Spryker\Service\UtilEncoding\UtilEncodingServiceInterface;
use SprykerDemo\Service\UrlBuilder\UrlBuilderServiceInterface;
use SprykerDemo\Shared\CompanyDocumentStorage\CompanyDocumentStorageConfig;

class CompanyDocumentStorageReader implements CompanyDocumentStorageReaderInterface
{
    /**
     * @uses {@link \Spryker\Shared\FileManagerStorage\FileManagerStorageConfig::FILE_RESOURCE_NAME}
     *
     * @var string
     */
    protected const FILE_RESOURCE_NAME = 'file';

    /**
     * @var string
     */
    protected const FILE_STORAGE_NAME = 'file-manager';

    /**
     * @var \Spryker\Client\Storage\StorageClientInterface
     */
    protected StorageClientInterface $storageClient;

    /**
     * @var \Spryker\Service\Synchronization\SynchronizationServiceInterface
     */
    protected SynchronizationServiceInterface $synchronizationService;

    /**
     * @var \Spryker\Service\UtilEncoding\UtilEncodingServiceInterface
     */
    protected UtilEncodingServiceInterface $utilEncodingService;

    /**
     * @var \SprykerDemo\Service\UrlBuilder\UrlBuilderServiceInterface
     */
    protected UrlBuilderServiceInterface $urlBuilderService;

    /**
     * @param \Spryker\Client\Storage\StorageClientInterface $storageClient
     * @param \Spryker\Service\Synchronization\SynchronizationServiceInterface $synchronizationService
     * @param \Spryker\Service\UtilEncoding\UtilEncodingServiceInterface $utilEncodingService
     * @param \SprykerDemo\Service\UrlBuilder\UrlBuilderServiceInterface $urlBuilderService
     */
    public function __construct(
        StorageClientInterface $storageClient,
        SynchronizationServiceInterface $synchronizationService,
        UtilEncodingServiceInterface $utilEncodingService,
        UrlBuilderServiceInterface $urlBuilderService
    ) {
        $this->storageClient = $storageClient;
        $this->synchronizationService = $synchronizationService;
        $this->utilEncodingService = $utilEncodingService;
        $this->urlBuilderService = $urlBuilderService;
    }

    /**
     * @param \Generated\Shared\Transfer\CompanyDocumentStorageCriteriaTransfer $companyDocumentStorageCriteriaTransfer
     *
     * @return \Generated\Shared\Transfer\CompanyDocumentsCollectionTransfer
     */
    public function getCompanyDocuments(
        CompanyDocumentStorageCriteriaTransfer $companyDocumentStorageCriteriaTransfer
    ): CompanyDocumentsCollectionTransfer {
        $companyDocumentsCollectionTransfer = new CompanyDocumentsCollectionTransfer();
        $companyDocumentStorageDataTransfer = $this->getCompanyDocumentStorageDataTransfer($companyDocumentStorageCriteriaTransfer);

        if ($companyDocumentStorageDataTransfer === null) {
            return $companyDocumentsCollectionTransfer;
        }

        $fileStorageDataTransfers = $this->getFileStorageDataTransfers(
            $companyDocumentStorageDataTransfer->getFileIds(),
            $companyDocumentStorageCriteriaTransfer->getLocaleNameOrFail(),
        );

        return $this->mapFileStorageDataTransfersToCompanyDocumentCollectionTransfer(
            $fileStorageDataTransfers,
            $companyDocumentsCollectionTransfer,
        );
    }

    /**
     * @param \Generated\Shared\Transfer\CompanyDocumentStorageCriteriaTransfer $companyDocumentStorageCriteriaTransfer
     *
     * @return \Generated\Shared\Transfer\CompanyDocumentStorageDataTransfer|null
     */
    protected function getCompanyDocumentStorageDataTransfer(
        CompanyDocumentStorageCriteriaTransfer $companyDocumentStorageCriteriaTransfer
    ): ?CompanyDocumentStorageDataTransfer {
        $companyDocumentStorageKey = $this->generateKey(
            (string)$companyDocumentStorageCriteriaTransfer->getCompanyId(),
            $companyDocumentStorageCriteriaTransfer->getLocaleNameOrFail(),
            CompanyDocumentStorageConfig::COMPANY_DOCUMENT_RESOURCE_NAME,
        );
        $companyDocumentStorageResult = $this->storageClient->get($companyDocumentStorageKey);

        if (!$companyDocumentStorageResult) {
            return null;
        }

        return (new CompanyDocumentStorageDataTransfer())->fromArray($companyDocumentStorageResult, true);
    }

    /**
     * TODO: evaluate the need to move this method to FileStorage module.
     *
     * @param array<int> $fileIds
     * @param string $localeName
     *
     * @return array<\Generated\Shared\Transfer\FileStorageDataTransfer>
     */
    protected function getFileStorageDataTransfers(array $fileIds, string $localeName): array
    {
        $fileStorageDataTransfers = [];
        $fileStorageKeys = $this->getFileStorageKeys($fileIds, $localeName);
        $fileStorageResults = $this->storageClient->getMulti($fileStorageKeys);

        foreach ($fileStorageResults as $fileStorageResult) {
            /** @var array<string, \Generated\Shared\Transfer\FileStorageDataTransfer> $decodedFileStorageResult */
            $decodedFileStorageResult = $this->utilEncodingService->decodeJson($fileStorageResult, true);
            $fileStorageDataTransfer = new FileStorageDataTransfer();
            $fileStorageDataTransfer->fromArray($decodedFileStorageResult, true);
            $fileStorageDataTransfers[] = $fileStorageDataTransfer;
        }

        return $fileStorageDataTransfers;
    }

    /**
     * @param array<int> $fileIds
     * @param string $localeName
     *
     * @return array<string>
     */
    protected function getFileStorageKeys(array $fileIds, string $localeName): array
    {
        $fileStorageKeys = [];

        foreach ($fileIds as $fileId) {
            $fileStorageKeys[] = $this->generateKey(
                (string)$fileId,
                $localeName,
                static::FILE_RESOURCE_NAME,
            );
        }

        return $fileStorageKeys;
    }

    /**
     * @param array<\Generated\Shared\Transfer\FileStorageDataTransfer> $fileStorageDataTransfers
     * @param \Generated\Shared\Transfer\CompanyDocumentsCollectionTransfer $companyDocumentsCollectionTransfer
     *
     * @return \Generated\Shared\Transfer\CompanyDocumentsCollectionTransfer
     */
    protected function mapFileStorageDataTransfersToCompanyDocumentCollectionTransfer(
        array $fileStorageDataTransfers,
        CompanyDocumentsCollectionTransfer $companyDocumentsCollectionTransfer
    ): CompanyDocumentsCollectionTransfer {
        foreach ($fileStorageDataTransfers as $fileStorageDataTransfer) {
            $companyDocumentTransfer = new CompanyDocumentTransfer();
            $companyDocumentTransfer->setIdFile($fileStorageDataTransfer->getFkFile());
            $companyDocumentTransfer->setFileName($fileStorageDataTransfer->getFileName());
            $companyDocumentTransfer->setCreatedAt($fileStorageDataTransfer->getCreatedAt());
            $companyDocumentTransfer->setPublicUrl($this->getFilePublicUrl($fileStorageDataTransfer));

            $companyDocumentsCollectionTransfer->addDocument($companyDocumentTransfer);
        }

        return $companyDocumentsCollectionTransfer;
    }

    /**
     * @param string $keyName
     * @param string $localeName
     * @param string $resourceName
     *
     * @return string
     */
    protected function generateKey(string $keyName, string $localeName, string $resourceName): string
    {
        $synchronizationDataTransfer = new SynchronizationDataTransfer();
        $synchronizationDataTransfer->setReference($keyName);
        $synchronizationDataTransfer->setLocale($localeName);

        return $this->synchronizationService
            ->getStorageKeyBuilder($resourceName)
            ->generateKey($synchronizationDataTransfer);
    }

    /**
     * @param \Generated\Shared\Transfer\FileStorageDataTransfer $fileStorageDataTransfer
     *
     * @return string
     */
    protected function getFilePublicUrl(FileStorageDataTransfer $fileStorageDataTransfer): string
    {
        return $this->urlBuilderService->buildFileUrl($fileStorageDataTransfer->getStorageFileNameOrFail(), static::FILE_STORAGE_NAME);
    }
}
