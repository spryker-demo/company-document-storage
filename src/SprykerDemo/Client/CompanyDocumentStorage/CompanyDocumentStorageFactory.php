<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace SprykerDemo\Client\CompanyDocumentStorage;

use Spryker\Client\Kernel\AbstractFactory;
use Spryker\Client\Storage\StorageClientInterface;
use Spryker\Service\Synchronization\SynchronizationServiceInterface;
use Spryker\Service\UtilEncoding\UtilEncodingServiceInterface;
use SprykerDemo\Client\CompanyDocumentStorage\Builder\UrlBuilder;
use SprykerDemo\Client\CompanyDocumentStorage\Builder\UrlBuilderInterface;
use SprykerDemo\Client\CompanyDocumentStorage\Storage\CompanyDocumentStorageReader;
use SprykerDemo\Client\CompanyDocumentStorage\Storage\CompanyDocumentStorageReaderInterface;
use SprykerDemo\Service\UrlBuilder\UrlBuilderServiceInterface;

/**
 * @method \SprykerDemo\Client\CompanyDocumentStorage\CompanyDocumentStorageConfig getConfig()
 */
class CompanyDocumentStorageFactory extends AbstractFactory
{
    /**
     * @return \SprykerDemo\Client\CompanyDocumentStorage\Storage\CompanyDocumentStorageReaderInterface
     */
    public function createCompanyDocumentStorageReader(): CompanyDocumentStorageReaderInterface
    {
        return new CompanyDocumentStorageReader(
            $this->getStorageClient(),
            $this->getSynchronizationService(),
            $this->getUtilEncodingService(),
            $this->createUrlBuilder(),
        );
    }

    /**
     * @return \SprykerDemo\Client\CompanyDocumentStorage\Builder\UrlBuilderInterface
     */
    public function createUrlBuilder(): UrlBuilderInterface
    {
        return new UrlBuilder(
            $this->getUrlBuilderService(),
            $this->getConfig(),
        );
    }

    /**
     * @return \Spryker\Service\Synchronization\SynchronizationServiceInterface
     */
    public function getSynchronizationService(): SynchronizationServiceInterface
    {
        return $this->getProvidedDependency(CompanyDocumentStorageDependencyProvider::SERVICE_SYNCHRONIZATION);
    }

    /**
     * @return \Spryker\Client\Storage\StorageClientInterface
     */
    public function getStorageClient(): StorageClientInterface
    {
        return $this->getProvidedDependency(CompanyDocumentStorageDependencyProvider::CLIENT_STORAGE);
    }

    /**
     * @return \Spryker\Service\UtilEncoding\UtilEncodingServiceInterface
     */
    public function getUtilEncodingService(): UtilEncodingServiceInterface
    {
        return $this->getProvidedDependency(CompanyDocumentStorageDependencyProvider::SERVICE_UTIL_ENCODING);
    }

    /**
     * @return \SprykerDemo\Service\UrlBuilder\UrlBuilderServiceInterface
     */
    public function getUrlBuilderService(): UrlBuilderServiceInterface
    {
        return $this->getProvidedDependency(CompanyDocumentStorageDependencyProvider::SERVICE_URL_BUILDER);
    }
}
