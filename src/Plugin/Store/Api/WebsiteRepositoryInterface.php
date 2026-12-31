<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\StoreSortOrder\Plugin\Store\Api;

use Infrangible\StoreSortOrder\Model\Sorter;
use Magento\Store\Api\Data\WebsiteInterface;
use Magento\Store\Api\WebsiteRepositoryInterface as Subject;

/**
 * Sorts the websites of the admin.
 */
class WebsiteRepositoryInterface
{
    /**
     * @param Sorter $sorter
     */
    public function __construct(protected Sorter $sorter)
    {
    }

    /**
     * Sorts the list.
     *
     * @param Subject $subject
     * @param WebsiteInterface[] $result
     *
     * @return WebsiteInterface[]
     * @noinspection PhpUnusedParameterInspection the signature of the plugin is given
     */
    public function afterGetList(Subject $subject, array $result): array
    {
        return $this->sorter->sortWebsites($result);
    }
}
