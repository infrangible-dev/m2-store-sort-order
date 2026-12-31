<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\StoreSortOrder\Plugin\Customer\Ui\Component\Listing;

use FeWeDev\Base\Variables;
use Magento\Customer\Ui\Component\Listing\AttributeRepository as Subject;
use Magento\Store\Api\WebsiteRepositoryInterface;

/**
 * Sorts the websites in the filter of the customer list, which come from a cache.
 */
class AttributeRepository
{
    /**
     * @param WebsiteRepositoryInterface $websiteRepository
     * @param Variables $variables
     */
    public function __construct(protected WebsiteRepositoryInterface $websiteRepository, protected Variables $variables)
    {
    }

    /**
     * Sorts the options of the website.
     *
     * @param Subject $subject
     * @param array $result
     * @phpstan-param array<array-key, mixed> $result
     *
     * @return array
     * @phpstan-return array<array-key, mixed>
     * @noinspection PhpUnusedParameterInspection the signature of the plugin is given
     */
    public function afterGetList(Subject $subject, array $result): array
    {
        $attribute = $result[ 'website_id' ] ?? null;

        if (is_array($attribute) && is_array($attribute[ 'options' ] ?? null)) {
            $positions = [];

            foreach ($this->websiteRepository->getList() as $website) {
                $positions[ $this->variables->intValue($website->getId()) ] = count($positions);
            }

            $getPosition = fn (mixed $option): int => is_array($option) && is_numeric($option[ 'value' ] ?? null) ?
                $positions[ $this->variables->intValue($option[ 'value' ]) ] ?? PHP_INT_MAX : -1;

            usort(
                $attribute[ 'options' ],
                static fn (mixed $first, mixed $second): int => $getPosition($first) <=> $getPosition($second)
            );

            $result[ 'website_id' ] = $attribute;
        }

        return $result;
    }
}
