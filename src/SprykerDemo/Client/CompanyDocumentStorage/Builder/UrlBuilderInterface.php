<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace SprykerDemo\Client\CompanyDocumentStorage\Builder;

use Generated\Shared\Transfer\FileStorageDataTransfer;

interface UrlBuilderInterface
{
    /**
     * @param \Generated\Shared\Transfer\FileStorageDataTransfer $fileStorageDataTransfer
     *
     * @return string
     */
    public function getFilePublicUrl(FileStorageDataTransfer $fileStorageDataTransfer): string;
}
