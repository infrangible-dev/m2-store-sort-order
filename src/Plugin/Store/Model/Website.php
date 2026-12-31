<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\StoreSortOrder\Plugin\Store\Model;

use Infrangible\StoreSortOrder\Model\Sorter;
use Magento\Store\Api\Data\GroupInterface;
use Magento\Store\Api\StoreRepositoryInterface;
use Magento\Store\Model\Website as Subject;

/**
 * Sorts the stores of a website.
 */
class Website
{
    /**
     * @param Sorter $sorter
     * @param StoreRepositoryInterface $storeRepository
     */
    public function __construct(protected Sorter $sorter, protected StoreRepositoryInterface $storeRepository)
    {
    }

    /**
     * Sorts the list.
     *
     * @param Subject $subject
     * @param GroupInterface[] $result
     *
     * @return GroupInterface[]
     * @noinspection PhpUnusedParameterInspection the signature of the plugin is given
     */
    public function afterGetGroups(Subject $subject, array $result): array
    {
        return $this->sorter->sortGroups($result, $this->storeRepository->getList());
    }
}
