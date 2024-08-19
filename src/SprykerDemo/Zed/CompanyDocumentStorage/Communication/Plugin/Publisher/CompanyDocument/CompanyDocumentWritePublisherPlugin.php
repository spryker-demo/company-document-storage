<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace SprykerDemo\Zed\CompanyDocumentStorage\Communication\Plugin\Publisher\CompanyDocument;

use Spryker\Zed\Kernel\Communication\AbstractPlugin;
use Spryker\Zed\PublisherExtension\Dependency\Plugin\PublisherPluginInterface;
use SprykerDemo\Shared\CompanyDocumentStorage\CompanyDocumentStorageConfig;

/**
 * @method \SprykerDemo\Zed\CompanyDocumentStorage\Business\CompanyDocumentStorageFacadeInterface getFacade()
 * @method \SprykerDemo\Zed\CompanyDocumentStorage\CompanyDocumentStorageConfig getConfig()
 */
class CompanyDocumentWritePublisherPlugin extends AbstractPlugin implements PublisherPluginInterface
{
    /**
     * {@inheritDoc}
     *
     * @api
     *
     * @param array<\Generated\Shared\Transfer\EventEntityTransfer> $eventEntityTransfers
     * @param string $eventName
     *
     * @return void
     */
    public function handleBulk(array $eventEntityTransfers, $eventName)
    {
        $this->getFacade()->writeCompanyDocumentsByFileEvents($eventEntityTransfers, $eventName);
    }

    /**
     * {@inheritDoc}
     *
     * @api
     *
     * @return array<string>
     */
    public function getSubscribedEvents(): array
    {
        return [
            CompanyDocumentStorageConfig::COMPANY_DOCUMENT_PUBLISH_WRITE,
            CompanyDocumentStorageConfig::ENTITY_SPY_FILE_CREATE,
            CompanyDocumentStorageConfig::ENTITY_SPY_FILE_UPDATE,
            CompanyDocumentStorageConfig::ENTITY_FILE_LOCALIZED_ATTRIBUTES_CREATE,
            CompanyDocumentStorageConfig::ENTITY_FILE_LOCALIZED_ATTRIBUTES_UPDATE,
            CompanyDocumentStorageConfig::ENTITY_FILE_LOCALIZED_ATTRIBUTES_DELETE,
        ];
    }
}
