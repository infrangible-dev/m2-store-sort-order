<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\StoreSortOrder\Plugin\Store\Api;

use Infrangible\StoreSortOrder\Model\Sorter;
use Magento\Store\Api\Data\GroupInterface;
use Magento\Store\Api\GroupRepositoryInterface as Subject;
use Magento\Store\Api\StoreRepositoryInterface;

/**
 * Sorts the stores of the admin.
 */
class GroupRepositoryInterface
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
    public function afterGetList(Subject $subject, array $result): array
    {
        return $this->sorter->sortGroups($result, $this->storeRepository->getList());
    }
}
