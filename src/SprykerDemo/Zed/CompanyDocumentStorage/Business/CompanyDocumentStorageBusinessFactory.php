<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace SprykerDemo\Zed\CompanyDocumentStorage\Business;

use Spryker\Zed\EventBehavior\Business\EventBehaviorFacadeInterface;
use Spryker\Zed\Kernel\Business\AbstractBusinessFactory;
use Spryker\Zed\Locale\Business\LocaleFacadeInterface;
use SprykerDemo\Zed\CompanyDocument\Business\CompanyDocumentFacadeInterface;
use SprykerDemo\Zed\CompanyDocumentStorage\Business\Deleter\CompanyDocumentStorageDeleter;
use SprykerDemo\Zed\CompanyDocumentStorage\Business\Deleter\CompanyDocumentStorageDeleterInterface;
use SprykerDemo\Zed\CompanyDocumentStorage\Business\Writer\CompanyDocumentStorageWriter;
use SprykerDemo\Zed\CompanyDocumentStorage\Business\Writer\CompanyDocumentStorageWriterInterface;
use SprykerDemo\Zed\CompanyDocumentStorage\CompanyDocumentStorageDependencyProvider;

/**
 * @method \SprykerDemo\Zed\CompanyDocumentStorage\Persistence\CompanyDocumentStorageRepositoryInterface getRepository()
 * @method \SprykerDemo\Zed\CompanyDocumentStorage\Persistence\CompanyDocumentStorageEntityManagerInterface getEntityManager()
 * @method \SprykerDemo\Zed\CompanyDocumentStorage\CompanyDocumentStorageConfig getConfig()
 */
class CompanyDocumentStorageBusinessFactory extends AbstractBusinessFactory
{
    /**
     * @return \SprykerDemo\Zed\CompanyDocumentStorage\Business\Writer\CompanyDocumentStorageWriterInterface
     */
    public function createCompanyDocumentStorageWriter(): CompanyDocumentStorageWriterInterface
    {
        return new CompanyDocumentStorageWriter(
            $this->getEventBehaviorFacade(),
            $this->getRepository(),
            $this->getEntityManager(),
            $this->getCompanyDocumentFacade(),
            $this->getLocaleFacade(),
            $this->getConfig(),
        );
    }

    /**
     * @return \SprykerDemo\Zed\CompanyDocumentStorage\Business\Deleter\CompanyDocumentStorageDeleterInterface
     */
    public function createCompanyDocumentStorageDeleter(): CompanyDocumentStorageDeleterInterface
    {
        return new CompanyDocumentStorageDeleter(
            $this->getEventBehaviorFacade(),
            $this->getRepository(),
            $this->getEntityManager(),
        );
    }

    /**
     * @return \Spryker\Zed\EventBehavior\Business\EventBehaviorFacadeInterface
     */
    public function getEventBehaviorFacade(): EventBehaviorFacadeInterface
    {
        return $this->getProvidedDependency(CompanyDocumentStorageDependencyProvider::FACADE_EVENT_BEHAVIOR);
    }

    /**
     * @return \Spryker\Zed\Locale\Business\LocaleFacadeInterface
     */
    public function getLocaleFacade(): LocaleFacadeInterface
    {
        return $this->getProvidedDependency(CompanyDocumentStorageDependencyProvider::FACADE_LOCALE);
    }

    /**
     * @return \SprykerDemo\Zed\CompanyDocument\Business\CompanyDocumentFacadeInterface
     */
    public function getCompanyDocumentFacade(): CompanyDocumentFacadeInterface
    {
        return $this->getProvidedDependency(CompanyDocumentStorageDependencyProvider::FACADE_COMPANY_DOCUMENT);
    }
}
