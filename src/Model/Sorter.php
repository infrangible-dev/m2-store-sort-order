<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\StoreSortOrder\Model;

use Closure;
use FeWeDev\Base\Variables;
use Magento\Framework\DataObject;
use Magento\Store\Api\Data\GroupInterface;
use Magento\Store\Api\Data\StoreInterface;
use Magento\Store\Api\Data\WebsiteInterface;

/**
 * Sorts websites, stores and store views. The keys are kept, and entries with the same position keep their order.
 */
class Sorter
{
    /**
     * @param Variables $variables
     */
    public function __construct(protected Variables $variables)
    {
    }

    /**
     * Sorts websites by their sort order.
     *
     * @param WebsiteInterface[] $websites
     *
     * @return WebsiteInterface[]
     */
    public function sortWebsites(array $websites): array
    {
        return $this->sort($websites, fn (WebsiteInterface $website): int => $this->getSortOrder($website));
    }

    /**
     * Sorts store views by their sort order.
     *
     * @param StoreInterface[] $stores
     *
     * @return StoreInterface[]
     */
    public function sortStores(array $stores): array
    {
        return $this->sort($stores, fn (StoreInterface $store): int => $this->getSortOrder($store));
    }

    /**
     * Sorts stores by the lowest sort order of their store views, because they have none of their own.
     *
     * @param GroupInterface[] $groups
     * @param StoreInterface[] $stores all store views
     *
     * @return GroupInterface[]
     */
    public function sortGroups(array $groups, array $stores): array
    {
        $sortOrders = [];

        foreach ($stores as $store) {
            $groupId = $this->variables->intValue($store->getStoreGroupId());
            $sortOrder = $this->getSortOrder($store);

            $sortOrders[ $groupId ] = min($sortOrders[ $groupId ] ?? $sortOrder, $sortOrder);
        }

        // stores without store views at the end
        return $this->sort(
            $groups,
            fn (GroupInterface $group): int =>
                $sortOrders[ $this->variables->intValue($group->getId()) ] ?? PHP_INT_MAX
        );
    }

    /**
     * Sorts entries by a number. The entry of the admin with the ID 0 stays the first one.
     *
     * @param array $entries
     * @param Closure $getPosition
     *
     * @return array
     * @phpstan-template T of WebsiteInterface|GroupInterface|StoreInterface
     * @phpstan-param T[] $entries
     * @phpstan-param Closure(T): int $getPosition
     * @phpstan-return T[]
     */
    private function sort(array $entries, Closure $getPosition): array
    {
        $isRegular = fn (WebsiteInterface|GroupInterface|StoreInterface $entry): bool =>
            $this->variables->intValue($entry->getId()) !== 0;

        uasort(
            $entries,
            static fn (
                WebsiteInterface|GroupInterface|StoreInterface $first,
                WebsiteInterface|GroupInterface|StoreInterface $second
            ): int => [$isRegular($first), $getPosition($first)] <=> [$isRegular($second), $getPosition($second)]
        );

        return $entries;
    }

    /**
     * Returns the sort order, which is missing in the interfaces.
     *
     * @param WebsiteInterface|StoreInterface $entry
     *
     * @return int
     */
    private function getSortOrder(WebsiteInterface|StoreInterface $entry): int
    {
        return $entry instanceof DataObject ? $this->variables->intValue($entry->getData('sort_order') ?? 0) : 0;
    }
}
