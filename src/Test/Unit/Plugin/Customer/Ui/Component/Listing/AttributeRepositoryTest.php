<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\StoreSortOrder\Test\Unit\Plugin\Customer\Ui\Component\Listing;

use FeWeDev\Base\Variables;
use Infrangible\StoreSortOrder\Plugin\Customer\Ui\Component\Listing\AttributeRepository;
use Magento\Customer\Ui\Component\Listing\AttributeRepository as Subject;
use Magento\Store\Api\WebsiteRepositoryInterface;
use Magento\Store\Model\Website;
use PHPUnit\Framework\TestCase;

/**
 * Tests sorting the websites in the filter of the customer list.
 */
class AttributeRepositoryTest extends TestCase
{
    /**
     * The options follow the websites, other attributes stay as they are.
     *
     * @return void
     */
    public function testOptions(): void
    {
        $websites = [];

        foreach (['0', '2', '1'] as $websiteId) {
            $website = $this->createStub(Website::class);
            $website->method('getId')->willReturn($websiteId);

            $websites[] = $website;
        }

        $websiteRepository = $this->createStub(WebsiteRepositoryInterface::class);
        $websiteRepository->method('getList')->willReturn($websites);

        $first = ['value' => '1', 'label' => 'First'];
        $second = ['value' => '2', 'label' => 'Second'];
        $empty = ['value' => '', 'label' => ' '];

        $plugin = new AttributeRepository($websiteRepository, new Variables());

        $this->assertSame(
            ['website_id' => ['options' => [$empty, $second, $first]], 'gender' => ['options' => [$first, $second]]],
            $plugin->afterGetList(
                $this->createStub(Subject::class),
                ['website_id' => ['options' => [$empty, $first, $second]], 'gender' => ['options' => [$first, $second]]]
            )
        );
        $this->assertSame([], $plugin->afterGetList($this->createStub(Subject::class), []));
    }
}
