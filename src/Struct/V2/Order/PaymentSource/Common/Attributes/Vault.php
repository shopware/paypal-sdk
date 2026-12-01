<?php declare(strict_types=1);
/*
 * (c) shopware AG <info@shopware.com>
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Shopware\PayPalSDK\Struct\V2\Order\PaymentSource\Common\Attributes;

use OpenApi\Attributes as OA;
use Shopware\PayPalSDK\Struct\Struct;
use Shopware\PayPalSDK\Struct\V2\Common\Link;
use Shopware\PayPalSDK\Struct\V2\Common\LinkCollection;

#[OA\Schema(schema: 'paypal_v2_order_payment_source_common_attributes_vault', required: ['status'])]
class Vault extends Struct
{
    public const string STORE_IN_VAULT_ON_SUCCESS = 'ON_SUCCESS';
    public const string USAGE_TYPE_MERCHANT = 'MERCHANT';

    #[OA\Property(property: 'id', type: 'string', minLength: 1, maxLength: 255)]
    protected ?string $id = null;

    #[OA\Property(property: 'store_in_vault', type: 'string')]
    protected ?string $storeInVault = null;

    #[OA\Property(property: 'usage_type', type: 'string')]
    protected ?string $usageType = null;

    #[OA\Property(property: 'status', readOnly: true, type: 'string')]
    protected string $status;

    #[OA\Property(property: 'confirm_payment_token', type: 'string')]
    protected ?string $confirmPaymentToken = null;

    #[OA\Property(property: 'permit_multiple_payment_tokens', type: 'boolean')]
    protected ?bool $permitMultiplePaymentTokens = null;

    #[OA\Property(property: 'customer', ref: Customer::class)]
    protected ?Customer $customer = null;

    #[OA\Property(property: 'links', type: 'array', items: new OA\Items(ref: Link::class), minItems: 1, maxItems: 10)]
    protected ?LinkCollection $links = null;

    public function getId(): ?string
    {
        return $this->id;
    }

    public function setId(?string $id): void
    {
        $this->id = $id;
    }

    public function getStoreInVault(): ?string
    {
        return $this->storeInVault;
    }

    public function setStoreInVault(?string $storeInVault): void
    {
        $this->storeInVault = $storeInVault;
    }

    public function getUsageType(): ?string
    {
        return $this->usageType;
    }

    public function setUsageType(?string $usageType): void
    {
        $this->usageType = $usageType;
    }

    public function getStatus(): string
    {
        return $this->status;
    }

    public function setStatus(string $status): void
    {
        $this->status = $status;
    }

    public function getConfirmPaymentToken(): ?string
    {
        return $this->confirmPaymentToken;
    }

    public function setConfirmPaymentToken(?string $confirmPaymentToken): void
    {
        $this->confirmPaymentToken = $confirmPaymentToken;
    }

    public function isPermitMultiplePaymentTokens(): ?bool
    {
        return $this->permitMultiplePaymentTokens;
    }

    public function setPermitMultiplePaymentTokens(?bool $permitMultiplePaymentTokens): void
    {
        $this->permitMultiplePaymentTokens = $permitMultiplePaymentTokens;
    }

    public function getCustomer(): ?Customer
    {
        return $this->customer;
    }

    public function setCustomer(?Customer $customer): void
    {
        $this->customer = $customer;
    }

    public function getLinks(): LinkCollection
    {
        return $this->links ??= new LinkCollection();
    }

    public function setLinks(?LinkCollection $links): void
    {
        $this->links = $links;
    }
}
