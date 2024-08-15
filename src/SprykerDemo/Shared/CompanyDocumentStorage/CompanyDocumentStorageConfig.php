<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace SprykerDemo\Shared\CompanyDocumentStorage;

use Spryker\Shared\Kernel\AbstractSharedConfig;

class CompanyDocumentStorageConfig extends AbstractSharedConfig
{
    /**
     * Defines queue name as used for processing company document messages.
     *
     * @var string
     */
    public const PUBLISH_COMPANY_DOCUMENT_QUEUE = 'publish.company_document';

    /**
     * Defines queue name as used for processing company document messages.
     *
     * @var string
     */
    public const SYNC_STORAGE_COMPANY_DOCUMENT_QUEUE = 'sync.storage.company_document';

    /**
     * Defines resource name, that will be used for company documents.
     *
     * @var string
     */
    public const COMPANY_DOCUMENT_RESOURCE_NAME = 'company_document';

    /**
     * This events that will be used for key writing.
     *
     * @var string
     */
    public const COMPANY_DOCUMENT_PUBLISH_WRITE = 'Company.document.publish';

    /**
     * This events that will be used for key deleting.
     *
     * @var string
     */
    public const COMPANY_DOCUMENT_PUBLISH_DELETE = 'Company.document.unpublish';

    /**
     * This events will be used for spy_file entity creation.
     *
     * @var string
     */
    public const ENTITY_SPY_FILE_CREATE = 'Entity.spy_file.create';

    /**
     * This events will be used for spy_file entity changes.
     *
     * @var string
     */
    public const ENTITY_SPY_FILE_UPDATE = 'Entity.spy_file.update';

    /**
     * This events will be used for spy_file entity deletion.
     *
     * @var string
     */
    public const ENTITY_SPY_FILE_DELETE = 'Entity.spy_file.delete';

    /**
     * Specification:
     * - This events will be used for spy_file_localized_attributes entity creation
     *
     * @api
     *
     * @var string
     */
    public const ENTITY_FILE_LOCALIZED_ATTRIBUTES_CREATE = 'Entity.spy_file_localized_attributes.create';

    /**
     * Specification:
     * - This events will be used for spy_file_localized_attributes entity changes
     *
     * @api
     *
     * @var string
     */
    public const ENTITY_FILE_LOCALIZED_ATTRIBUTES_UPDATE = 'Entity.spy_file_localized_attributes.update';

    /**
     * Specification:
     * - This events will be used for spy_file_localized_attributes entity deletion
     *
     * @api
     *
     * @var string
     */
    public const ENTITY_FILE_LOCALIZED_ATTRIBUTES_DELETE = 'Entity.spy_file_localized_attributes.delete';
}
