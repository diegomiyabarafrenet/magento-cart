/**
 * Silently resolves the shipping address' region (state) from the postcode (CEP) on the
 * cart page's shipping estimation form, since the region field is always kept hidden
 * (see Miyabara\Cart\Model\LayoutProcessor\ShippingEstimation).
 *
 * Also force-corrects the country when the country field is hidden: the estimation form
 * resolves its initial address from the customer's saved/quote address (see
 * Magento_Checkout/js/view/cart/shipping-estimation.js -> resolveEstimationAddress()),
 * which can carry a non-default country (e.g. a customer account address in the US) even
 * though the shopper has no visible way to change it. Left uncorrected, that stale country
 * gets submitted alongside a BR postcode and Frenet silently returns zero rates for it.
 */
define([
    'jquery',
    'uiRegistry',
    'mage/url'
], function ($, registry, url) {
    'use strict';

    var config = window.checkoutConfig && window.checkoutConfig.miyabaraCart || {};

    return function (target) {
        return target.extend({
            miyabaraLastLookupPostcode: null,

            /**
             * @override
             */
            initialize: function () {
                this._super();

                registry.async('checkoutProvider')(function (checkoutProvider) {
                    this.miyabaraEnforceFixedCountry(checkoutProvider.get('shippingAddress'), checkoutProvider);
                    checkoutProvider.on('shippingAddress', this.miyabaraOnShippingAddressChange.bind(this, checkoutProvider));
                }.bind(this));

                return this;
            },

            /**
             * @param {Object} shippingAddressData
             * @param {Object} checkoutProvider
             */
            miyabaraEnforceFixedCountry: function (shippingAddressData, checkoutProvider) {
                if (config.countryFieldVisible ||
                    !config.defaultCountry ||
                    !shippingAddressData ||
                    shippingAddressData.country_id === config.defaultCountry
                ) {
                    return false;
                }

                checkoutProvider.set(
                    'shippingAddress',
                    $.extend({}, shippingAddressData, {country_id: config.defaultCountry})
                );

                return true;
            },

            /**
             * @param {Object} checkoutProvider
             * @param {Object} shippingAddressData
             */
            miyabaraOnShippingAddressChange: function (checkoutProvider, shippingAddressData) {
                if (this.miyabaraEnforceFixedCountry(shippingAddressData, checkoutProvider)) {
                    // shippingAddress was just corrected, which re-triggers this handler with
                    // the fixed country - nothing further to do on this stale pass
                    return;
                }

                var postcode = String(shippingAddressData.postcode || '').replace(/\D/g, '');

                if (postcode.length !== 8 ||
                    postcode === this.miyabaraLastLookupPostcode ||
                    shippingAddressData.country_id !== 'BR'
                ) {
                    return;
                }

                this.miyabaraLastLookupPostcode = postcode;
                this.miyabaraLookupRegion(postcode);
            },

            /**
             * @param {String} postcode
             */
            miyabaraLookupRegion: function (postcode) {
                $.ajax({
                    url: url.build('miyabara_cart/postcode/lookup'),
                    type: 'POST',
                    dataType: 'json',
                    data: {
                        postcode: postcode
                    }
                }).done(function (response) {
                    if (!response || !response.success || !response.region_id) {
                        return;
                    }

                    registry.async('checkoutProvider')(function (checkoutProvider) {
                        checkoutProvider.set(
                            'shippingAddress',
                            $.extend({}, checkoutProvider.get('shippingAddress'), {
                                region_id: response.region_id,
                                region: response.uf
                            })
                        );
                    });
                });
                // .fail() intentionally not handled: a lookup failure must never block the
                // shopper - postcode/country still submit normally, region simply stays empty.
            }
        });
    };
});
