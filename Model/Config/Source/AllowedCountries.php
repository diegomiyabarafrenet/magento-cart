<?php

declare(strict_types=1);

namespace Miyabara\Cart\Model\Config\Source;

use Magento\Directory\Model\ResourceModel\Country\CollectionFactory as CountryCollectionFactory;
use Magento\Framework\Data\OptionSourceInterface;

/**
 * Countries served by Frenet: Brazil, Mexico and Colombia.
 */
class AllowedCountries implements OptionSourceInterface
{
    public const BR = 'BR';
    public const MX = 'MX';
    public const CO = 'CO';

    private const ALLOWED_COUNTRY_IDS = [self::BR, self::MX, self::CO];

    private CountryCollectionFactory $countryCollectionFactory;

    public function __construct(CountryCollectionFactory $countryCollectionFactory)
    {
        $this->countryCollectionFactory = $countryCollectionFactory;
    }

    /**
     * @inheritdoc
     */
    public function toOptionArray(): array
    {
        $collection = $this->countryCollectionFactory->create();
        $collection->addFieldToFilter('country_id', ['in' => self::ALLOWED_COUNTRY_IDS]);

        $optionsByCountryId = [];
        foreach ($collection->toOptionArray(false) as $option) {
            $optionsByCountryId[$option['value']] = $option;
        }

        $options = [];
        foreach (self::ALLOWED_COUNTRY_IDS as $countryId) {
            if (isset($optionsByCountryId[$countryId])) {
                $options[] = $optionsByCountryId[$countryId];
            }
        }

        return $options;
    }
}
