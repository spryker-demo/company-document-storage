<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace SprykerDemo\Zed\CompanyDocumentStorage;

use Spryker\Zed\Kernel\AbstractBundleConfig;
use SprykerDemo\Shared\CompanyDocumentStorage\CompanyDocumentStorageConfig as SharedCompanyDocumentStorageConfig;

class CompanyDocumentStorageConfig extends AbstractBundleConfig
{
    /**
     * @var string
     */
    protected const STORAGE_COMPOSITE_KEY = 'composite_key';

    /**
     * @var array<string>
     */
    protected const FILE_LOCALIZED_ATTRIBUTE_EVENT_NAMES = [
        SharedCompanyDocumentStorageConfig::ENTITY_FILE_LOCALIZED_ATTRIBUTES_CREATE,
        SharedCompanyDocumentStorageConfig::ENTITY_FILE_LOCALIZED_ATTRIBUTES_UPDATE,
        SharedCompanyDocumentStorageConfig::ENTITY_FILE_LOCALIZED_ATTRIBUTES_DELETE,
    ];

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
     * @return string|null
     */
    public function getSynchronizationQueuePoolName(): ?string
    {
        return null;
    }

    /**
     * @api
     *
     * @return array<string>
     */
    public function getFileLocalizedAttributeEventNames(): array
    {
        return static::FILE_LOCALIZED_ATTRIBUTE_EVENT_NAMES;
    }
}
