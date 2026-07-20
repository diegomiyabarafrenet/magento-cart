<?php

declare(strict_types=1);

namespace Miyabara\Cart\Model\PostcodeLookup;

use Magento\Framework\HTTP\Client\Curl;
use Psr\Log\LoggerInterface;

/**
 * Resolves a Brazilian postcode (CEP) to its UF (state) and city via the public ViaCEP API.
 *
 * @see https://viacep.com.br/
 */
class ViaCepClient
{
    private const ENDPOINT = 'https://viacep.com.br/ws/%s/json/';
    private const TIMEOUT_SECONDS = 3;

    private Curl $curl;

    private LoggerInterface $logger;

    public function __construct(Curl $curl, LoggerInterface $logger)
    {
        $this->curl = $curl;
        $this->logger = $logger;
    }

    /**
     * @param string $postcode 8-digit CEP, digits only
     * @return array{uf: string, city: string}|null
     */
    public function lookup(string $postcode): ?array
    {
        try {
            $this->curl->setTimeout(self::TIMEOUT_SECONDS);
            $this->curl->get(sprintf(self::ENDPOINT, $postcode));

            if ($this->curl->getStatus() !== 200) {
                return null;
            }

            $data = json_decode($this->curl->getBody(), true);

            if (!is_array($data) || empty($data['uf']) || !empty($data['erro'])) {
                return null;
            }

            return [
                'uf' => (string) $data['uf'],
                'city' => (string) ($data['localidade'] ?? ''),
            ];
        } catch (\Throwable $e) {
            $this->logger->warning('Miyabara_Cart: ViaCEP lookup failed - ' . $e->getMessage());

            return null;
        }
    }
}
