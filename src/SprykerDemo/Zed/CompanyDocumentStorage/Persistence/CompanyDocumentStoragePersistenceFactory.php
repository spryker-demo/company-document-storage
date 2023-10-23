<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace SprykerDemo\Zed\CompanyDocumentStorage\Persistence;

use Orm\Zed\CompanyDocumentStorage\Persistence\SpyCompanyDocumentStorageQuery;
use Spryker\Zed\Kernel\Persistence\AbstractPersistenceFactory;
use SprykerDemo\Zed\CompanyDocumentStorage\Persistence\Propel\Mapper\CompanyDocumentStorageMapper;

/**
 * @method \SprykerDemo\Zed\CompanyDocumentStorage\CompanyDocumentStorageConfig getConfig()
 */
class CompanyDocumentStoragePersistenceFactory extends AbstractPersistenceFactory
{
    /**
     * @return \SprykerDemo\Zed\CompanyDocumentStorage\Persistence\Propel\Mapper\CompanyDocumentStorageMapper
     */
    public function createCompanyDocumentStorageMapper(): CompanyDocumentStorageMapper
    {
        return new CompanyDocumentStorageMapper();
    }

    /**
     * @return \Orm\Zed\CompanyDocumentStorage\Persistence\SpyCompanyDocumentStorageQuery
     */
    public function createCompanyDocumentStorageQuery(): SpyCompanyDocumentStorageQuery
    {
        return SpyCompanyDocumentStorageQuery::create();
    }
}
