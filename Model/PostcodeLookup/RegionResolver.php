<?php

declare(strict_types=1);

namespace Miyabara\Cart\Model\PostcodeLookup;

use Magento\Directory\Model\ResourceModel\Region\CollectionFactory as RegionCollectionFactory;

/**
 * Resolves a Magento region_id from a country id and a 2-letter region code (UF).
 */
class RegionResolver
{
    private RegionCollectionFactory $regionCollectionFactory;

    public function __construct(RegionCollectionFactory $regionCollectionFactory)
    {
        $this->regionCollectionFactory = $regionCollectionFactory;
    }

    public function resolveRegionId(string $countryId, string $regionCode): ?int
    {
        $collection = $this->regionCollectionFactory->create();
        $collection->addCountryFilter($countryId);
        $collection->addRegionCodeFilter($regionCode);

        $region = $collection->getFirstItem();

        return $region->getId() ? (int) $region->getId() : null;
    }
}
