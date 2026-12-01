<?php declare(strict_types=1);
/*
 * (c) shopware AG <info@shopware.com>
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Shopware\PayPalSDK\Struct\V1;

use OpenApi\Attributes as OA;
use Shopware\PayPalSDK\Struct\Struct;
use Shopware\PayPalSDK\Struct\V1\WalletDomain\Domain;
use Shopware\PayPalSDK\Struct\V1\WalletDomain\Merchant;

#[OA\Schema(schema: 'paypal_v1_wallet_domain', required: ['provider_type', 'domain'])]
class WalletDomain extends Struct
{
    #[OA\Property(property: 'provider_type', type: 'string')]
    protected string $providerType;

    #[OA\Property(property: 'domain', ref: Domain::class)]
    protected Domain $domain;

    #[OA\Property(property: 'merchant', ref: Merchant::class)]
    protected ?Merchant $merchant = null;

    #[OA\Property(property: 'reason', type: 'string')]
    protected ?string $reason = null;

    public function getProviderType(): string
    {
        return $this->providerType;
    }

    public function setProviderType(string $providerType): void
    {
        $this->providerType = $providerType;
    }

    public function getDomain(): Domain
    {
        return $this->domain;
    }

    public function setDomain(Domain $domain): void
    {
        $this->domain = $domain;
    }

    public function getMerchant(): ?Merchant
    {
        return $this->merchant;
    }

    public function setMerchant(?Merchant $merchant): void
    {
        $this->merchant = $merchant;
    }

    public function getReason(): ?string
    {
        return $this->reason;
    }

    public function setReason(?string $reason): void
    {
        $this->reason = $reason;
    }
}
