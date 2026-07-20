/**
 * Silently resolves the shipping address' region (state) from the postcode (CEP) on the
 * cart page's shipping estimation form, since the region field is always kept hidden
 * (see Miyabara\Cart\Model\LayoutProcessor\ShippingEstimation).
 */
define([
    'jquery',
    'uiRegistry',
    'mage/url'
], function ($, registry, url) {
    'use strict';

    return function (target) {
        return target.extend({
            miyabaraLastLookupPostcode: null,

            /**
             * @override
             */
            initialize: function () {
                this._super();

                registry.async('checkoutProvider')(function (checkoutProvider) {
                    checkoutProvider.on('shippingAddress', this.miyabaraOnShippingAddressChange.bind(this));
                }.bind(this));

                return this;
            },

            /**
             * @param {Object} shippingAddressData
             */
            miyabaraOnShippingAddressChange: function (shippingAddressData) {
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
