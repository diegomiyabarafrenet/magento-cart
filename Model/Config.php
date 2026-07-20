<?php

declare(strict_types=1);

namespace Miyabara\Cart\Model;

use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Store\Model\ScopeInterface;

class Config
{
    private const XML_PATH_SHOW_COUNTRY_FIELD = 'miyabara_cart/general/show_country_field';
    private const XML_PATH_DEFAULT_COUNTRY = 'miyabara_cart/general/default_country';

    private ScopeConfigInterface $scopeConfig;

    public function __construct(ScopeConfigInterface $scopeConfig)
    {
        $this->scopeConfig = $scopeConfig;
    }

    public function isCountryFieldVisible(?int $storeId = null): bool
    {
        return $this->scopeConfig->isSetFlag(
            self::XML_PATH_SHOW_COUNTRY_FIELD,
            ScopeInterface::SCOPE_STORE,
            $storeId
        );
    }

    public function getDefaultCountry(?int $storeId = null): string
    {
        return (string) $this->scopeConfig->getValue(
            self::XML_PATH_DEFAULT_COUNTRY,
            ScopeInterface::SCOPE_STORE,
            $storeId
        );
    }
}
