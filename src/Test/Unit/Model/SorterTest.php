<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\StoreSortOrder\Test\Unit\Model;

use FeWeDev\Base\Variables;
use Infrangible\StoreSortOrder\Model\Sorter;
use Magento\Store\Model\Group;
use Magento\Store\Model\Store;
use Magento\Store\Model\Website;
use PHPUnit\Framework\TestCase;

/**
 * Tests sorting websites, stores and store views.
 */
class SorterTest extends TestCase
{
    /**
     * The admin stays first, the keys are kept and entries with the same sort order keep their order.
     *
     * @return void
     */
    public function testWebsites(): void
    {
        $websites = [
            'france'  => $this->createWebsite(1, '20'),
            'admin'   => $this->createWebsite(0, '99'),
            'germany' => $this->createWebsite(2, '10'),
            'austria' => $this->createWebsite(3, '10'),
            'new'     => $this->createWebsite(4, null)
        ];

        $this->assertSame(
            ['admin', 'new', 'germany', 'austria', 'france'],
            array_keys((new Sorter(new Variables()))->sortWebsites($websites))
        );
    }

    /**
     * Stores follow their first store view, and stores without store views are at the end.
     *
     * @return void
     */
    public function testStoresAndGroups(): void
    {
        $sorter = new Sorter(new Variables());

        $stores = $sorter->sortStores(
            [
                'english' => $this->createStore(1, 1, '30'),
                'german'  => $this->createStore(2, 2, '10'),
                'french'  => $this->createStore(3, 1, '20'),
                'italian' => $this->createStore(4, 2, '40')
            ]
        );

        $this->assertSame(['german', 'french', 'english', 'italian'], array_keys($stores));

        $groups = [3 => $this->createGroup(3), 1 => $this->createGroup(1), 2 => $this->createGroup(2)];

        $this->assertSame([2, 1, 3], array_keys($sorter->sortGroups($groups, $stores)));
    }

    /**
     * Creates a website.
     *
     * @param int $id
     * @param string|null $sortOrder
     *
     * @return Website
     */
    private function createWebsite(int $id, ?string $sortOrder): Website
    {
        $website = $this->createStub(Website::class);
        $website->method('getId')->willReturn((string)$id);
        $website->method('getData')->willReturn($sortOrder);

        return $website;
    }

    /**
     * Creates a store view.
     *
     * @param int $id
     * @param int $groupId
     * @param string $sortOrder
     *
     * @return Store
     */
    private function createStore(int $id, int $groupId, string $sortOrder): Store
    {
        $store = $this->createStub(Store::class);
        $store->method('getId')->willReturn((string)$id);
        $store->method('getStoreGroupId')->willReturn((string)$groupId);
        $store->method('getData')->willReturn($sortOrder);

        return $store;
    }

    /**
     * Creates a store.
     *
     * @param int $id
     *
     * @return Group
     */
    private function createGroup(int $id): Group
    {
        $group = $this->createStub(Group::class);
        $group->method('getId')->willReturn((string)$id);

        return $group;
    }
}
