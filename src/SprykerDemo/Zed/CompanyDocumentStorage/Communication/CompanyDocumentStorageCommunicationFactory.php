<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace SprykerDemo\Zed\CompanyDocumentStorage\Communication;

use Spryker\Zed\Kernel\Communication\AbstractCommunicationFactory;
use SprykerDemo\Zed\CompanyDocument\Business\CompanyDocumentFacadeInterface;
use SprykerDemo\Zed\CompanyDocumentStorage\CompanyDocumentStorageDependencyProvider;

class CompanyDocumentStorageCommunicationFactory extends AbstractCommunicationFactory
{
    /**
     * @return \SprykerDemo\Zed\CompanyDocument\Business\CompanyDocumentFacadeInterface
     */
    public function getCompanyDocumentFacade(): CompanyDocumentFacadeInterface
    {
        return $this->getProvidedDependency(CompanyDocumentStorageDependencyProvider::FACADE_COMPANY_DOCUMENT);
    }
}
