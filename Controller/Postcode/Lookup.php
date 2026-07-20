<?php

declare(strict_types=1);

namespace Miyabara\Cart\Controller\Postcode;

use Magento\Framework\App\Action\HttpPostActionInterface;
use Magento\Framework\App\CsrfAwareActionInterface;
use Magento\Framework\App\Request\InvalidRequestException;
use Magento\Framework\App\RequestInterface;
use Magento\Framework\Controller\Result\JsonFactory;
use Magento\Framework\Controller\ResultInterface;
use Miyabara\Cart\Model\PostcodeLookup\RegionResolver;
use Miyabara\Cart\Model\PostcodeLookup\ViaCepClient;

/**
 * Resolves the Brazilian state (region_id) for a given CEP, so the cart's shipping
 * estimation form can submit it silently without ever showing a region field.
 */
class Lookup implements HttpPostActionInterface, CsrfAwareActionInterface
{
    public function __construct(
        private readonly RequestInterface $request,
        private readonly JsonFactory $jsonFactory,
        private readonly ViaCepClient $viaCepClient,
        private readonly RegionResolver $regionResolver
    ) {
    }

    public function execute(): ResultInterface
    {
        $result = $this->jsonFactory->create();
        $postcode = preg_replace('/\D/', '', (string) $this->request->getParam('postcode'));

        if (strlen($postcode) !== 8) {
            return $result->setData(['success' => false]);
        }

        $address = $this->viaCepClient->lookup($postcode);

        if ($address === null) {
            return $result->setData(['success' => false]);
        }

        $regionId = $this->regionResolver->resolveRegionId('BR', $address['uf']);

        return $result->setData([
            'success' => true,
            'uf' => $address['uf'],
            'city' => $address['city'],
            'region_id' => $regionId,
        ]);
    }

    /**
     * Read-only lookup endpoint, safe to exempt from CSRF form-key validation.
     */
    public function createCsrfValidationException(RequestInterface $request): ?InvalidRequestException
    {
        return null;
    }

    public function validateForCsrf(RequestInterface $request): bool
    {
        return true;
    }
}
