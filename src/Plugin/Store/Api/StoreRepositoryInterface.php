<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\StoreSortOrder\Plugin\Store\Api;

use Infrangible\StoreSortOrder\Model\Sorter;
use Magento\Store\Api\Data\StoreInterface;
use Magento\Store\Api\StoreRepositoryInterface as Subject;

/**
 * Sorts the store views of the admin.
 */
class StoreRepositoryInterface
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
     * @param StoreInterface[] $result
     *
     * @return StoreInterface[]
     * @noinspection PhpUnusedParameterInspection the signature of the plugin is given
     */
    public function afterGetList(Subject $subject, array $result): array
    {
        return $this->sorter->sortStores($result);
    }
}
