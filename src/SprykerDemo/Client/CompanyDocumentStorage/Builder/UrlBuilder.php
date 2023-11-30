<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace SprykerDemo\Client\CompanyDocumentStorage\Builder;

use Generated\Shared\Transfer\FileStorageDataTransfer;
use SprykerDemo\Client\CompanyDocumentStorage\CompanyDocumentStorageConfig;
use SprykerDemo\Service\UrlBuilder\UrlBuilderServiceInterface;

class UrlBuilder implements UrlBuilderInterface
{
 /**
  * @var \SprykerDemo\Service\UrlBuilder\UrlBuilderServiceInterface
  */
    protected UrlBuilderServiceInterface $urlBuilderService;

    /**
     * @var \SprykerDemo\Client\CompanyDocumentStorage\CompanyDocumentStorageConfig
     */
    protected CompanyDocumentStorageConfig $config;

    /**
     * @param \SprykerDemo\Service\UrlBuilder\UrlBuilderServiceInterface $urlBuilderService
     * @param \SprykerDemo\Client\CompanyDocumentStorage\CompanyDocumentStorageConfig $config
     */
    public function __construct(
        UrlBuilderServiceInterface $urlBuilderService,
        CompanyDocumentStorageConfig $config
    ) {
        $this->urlBuilderService = $urlBuilderService;
        $this->config = $config;
    }

    /**
     * @param \Generated\Shared\Transfer\FileStorageDataTransfer $fileStorageDataTransfer
     *
     * @return string
     */
    public function getFilePublicUrl(FileStorageDataTransfer $fileStorageDataTransfer): string
    {
        return $this->urlBuilderService->buildFileUrl(
            $fileStorageDataTransfer->getStorageFileNameOrFail(),
            $this->config->getStorageName(),
        );
    }
}
