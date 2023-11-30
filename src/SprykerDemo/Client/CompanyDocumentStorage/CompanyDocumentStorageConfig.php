<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace SprykerDemo\Client\CompanyDocumentStorage;

use Spryker\Client\Kernel\AbstractBundleConfig;
use SprykerDemo\Shared\CompanyDocumentStorage\CompanyDocumentStorageConstants;

class CompanyDocumentStorageConfig extends AbstractBundleConfig
{
    /**
     * @api
     *
     * @return string
     */
    public function getStorageName(): string
    {
        return $this->get(CompanyDocumentStorageConstants::STORAGE_NAME);
    }
}
