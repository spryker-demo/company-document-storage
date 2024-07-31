<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace SprykerDemo\Zed\CompanyDocumentStorage\Communication\Plugin\Publisher\CompanyDocument;

use Generated\Shared\Transfer\CompanyDocumentCriteriaTransfer;
use Generated\Shared\Transfer\FilterTransfer;
use Spryker\Zed\Kernel\Communication\AbstractPlugin;
use Spryker\Zed\PublisherExtension\Dependency\Plugin\PublisherTriggerPluginInterface;
use SprykerDemo\Shared\CompanyDocumentStorage\CompanyDocumentStorageConfig;

/**
 * @method \SprykerDemo\Zed\CompanyDocumentStorage\Communication\CompanyDocumentStorageCommunicationFactory getFactory()
 */
class CompanyDocumentPublisherTriggerPlugin extends AbstractPlugin implements PublisherTriggerPluginInterface
{
    /**
     * @uses \Orm\Zed\FileManager\Persistence\Map\SpyFileTableMap::COL_ID_FILE
     *
     * @var string
     */
    protected const COLUMN_ID_FILE = 'spy_file.id_file';

    /**
     * @uses \Propel\Runtime\ActiveQuery\Criteria::ASC
     *
     * @var string
     */
    protected const ORDER_DIRECTION_ACS = 'ASC';

    /**
     * {@inheritDoc}
     *
     * @api
     *
     * @param int $offset
     * @param int $limit
     *
     * @return array<\Generated\Shared\Transfer\CompanyDocumentTransfer>
     */
    public function getData(int $offset, int $limit): array
    {
        $companyDocumentCriteriaTransfer = (new CompanyDocumentCriteriaTransfer())
            ->setFilter($this->createFilterTransfer($offset, $limit));

        $companyDocumentsCollectionTransfer = $this->getFactory()
            ->getCompanyDocumentFacade()
            ->getCompanyDocuments($companyDocumentCriteriaTransfer);

        return $companyDocumentsCollectionTransfer->getDocuments()->getArrayCopy();
    }

    /**
     * {@inheritDoc}
     *
     * @api
     *
     * @return string
     */
    public function getResourceName(): string
    {
        return CompanyDocumentStorageConfig::COMPANY_DOCUMENT_RESOURCE_NAME;
    }

    /**
     * {@inheritDoc}
     *
     * @api
     *
     * @return string
     */
    public function getEventName(): string
    {
        return CompanyDocumentStorageConfig::COMPANY_DOCUMENT_PUBLISH_WRITE;
    }

    /**
     * {@inheritDoc}
     *
     * @api
     *
     * @return string|null
     */
    public function getIdColumnName(): ?string
    {
        return static::COLUMN_ID_FILE;
    }

    /**
     * @param int $offset
     * @param int $limit
     *
     * @return \Generated\Shared\Transfer\FilterTransfer
     */
    protected function createFilterTransfer(int $offset, int $limit): FilterTransfer
    {
        return (new FilterTransfer())
            ->setOffset($offset)
            ->setLimit($limit)
            ->setOrderBy(static::COLUMN_ID_FILE)
            ->setOrderDirection(static::ORDER_DIRECTION_ACS);
    }
}
