<?php

declare(strict_types=1);

namespace Miyabara\Cart\Model\LayoutProcessor;

use Magento\Checkout\Block\Checkout\LayoutProcessorInterface;
use Miyabara\Cart\Model\Config;
use Miyabara\Cart\Model\Config\Source\AllowedCountries;

/**
 * Hides the region field on the cart's shipping estimation form (region is resolved
 * silently from the postcode) and controls visibility/default value of the country field
 * according to store configuration.
 */
class ShippingEstimation implements LayoutProcessorInterface
{
    private const FIELDS_PATH = ['block-summary', 'children', 'block-shipping', 'children', 'address-fieldsets', 'children'];

    private Config $config;

    private AllowedCountries $allowedCountries;

    public function __construct(Config $config, AllowedCountries $allowedCountries)
    {
        $this->config = $config;
        $this->allowedCountries = $allowedCountries;
    }

    /**
     * @inheritdoc
     */
    public function process($jsLayout)
    {
        $fields = &$this->getFieldsNode($jsLayout);

        if ($fields === null) {
            return $jsLayout;
        }

        if (isset($fields['region_id'])) {
            $fields['region_id']['visible'] = false;
        }

        if (isset($fields['region'])) {
            $fields['region']['visible'] = false;
        }

        if (isset($fields['country_id'])) {
            $fields['country_id']['visible'] = $this->config->isCountryFieldVisible();

            if ($fields['country_id']['visible']) {
                $fields['country_id']['options'] = $this->allowedCountries->toOptionArray();
            }

            $fields['country_id']['value'] = $this->config->getDefaultCountry();
        }

        return $jsLayout;
    }

    /**
     * Navigate to the address-fieldsets children node, by reference, without auto-vivifying
     * missing intermediate keys (returns null if the expected structure isn't found).
     *
     * @param array $jsLayout
     * @return array|null
     */
    private function &getFieldsNode(array &$jsLayout): ?array
    {
        $null = null;

        if (!isset($jsLayout['components'])) {
            return $null;
        }

        $node = &$jsLayout['components'];

        foreach (self::FIELDS_PATH as $key) {
            if (!isset($node[$key])) {
                return $null;
            }
            $node = &$node[$key];
        }

        return $node;
    }
}
