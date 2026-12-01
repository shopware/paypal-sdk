<?php declare(strict_types=1);
/*
 * (c) shopware AG <info@shopware.com>
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Shopware\PayPalSDK\Struct\V1\MerchantIntegrations;

use OpenApi\Attributes as OA;
use Shopware\PayPalSDK\Struct\Struct;

#[OA\Schema(schema: 'paypal_v1_merchant_integrations_credentials', required: ['client_id', 'client_secret', 'payer_id'])]
class Credentials extends Struct
{
    #[OA\Property(property: 'client_id', type: 'string')]
    protected string $clientId;

    #[OA\Property(property: 'client_secret', type: 'string')]
    protected string $clientSecret;

    #[OA\Property(property: 'payer_id', type: 'string')]
    protected string $payerId;

    public function getClientId(): string
    {
        return $this->clientId;
    }

    public function setClientId(string $clientId): void
    {
        $this->clientId = $clientId;
    }

    public function getClientSecret(): string
    {
        return $this->clientSecret;
    }

    public function setClientSecret(string $clientSecret): void
    {
        $this->clientSecret = $clientSecret;
    }

    public function getPayerId(): string
    {
        return $this->payerId;
    }

    public function setPayerId(string $payerId): void
    {
        $this->payerId = $payerId;
    }

    /**
     * @return array<mixed>
     */
    public function __debugInfo(): array
    {
        return [];
    }

    public function jsonSerialize(): array
    {
        return [];
    }
}
