<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace SprykerDemo\Zed\CompanyDocumentStorage;

use Pyz\Zed\Synchronization\SynchronizationConfig;
use Spryker\Zed\Kernel\AbstractBundleConfig;

class CompanyDocumentStorageConfig extends AbstractBundleConfig
{
    /**
     * @var string
     */
    protected const STORAGE_COMPOSITE_KEY = 'composite_key';

    /**
     * @api
     *
     * @return string
     */
    public function getStorageCompositeKey(): string
    {
        return static::STORAGE_COMPOSITE_KEY;
    }

    /**
     * @api
     *
     * @return string
     */
    public function getSynchronizationQueuePoolName()
    {
        return SynchronizationConfig::DEFAULT_SYNCHRONIZATION_POOL_NAME;
    }
}
