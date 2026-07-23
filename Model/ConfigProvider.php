<?php

declare(strict_types=1);

namespace Miyabara\Cart\Model;

use Magento\Checkout\Model\ConfigProviderInterface;

/**
 * Exposes the shipping-estimation country settings to checkout/cart JS so the mixin can
 * enforce them against an already-resolved address (e.g. a customer's saved account
 * address), independent of the address-fieldset UI component's own bindable state.
 */
class ConfigProvider implements ConfigProviderInterface
{
    private Config $config;

    public function __construct(Config $config)
    {
        $this->config = $config;
    }

    /**
     * @inheritdoc
     */
    public function getConfig(): array
    {
        return [
            'miyabaraCart' => [
                'countryFieldVisible' => $this->config->isCountryFieldVisible(),
                'defaultCountry' => $this->config->getDefaultCountry(),
            ],
        ];
    }
}
