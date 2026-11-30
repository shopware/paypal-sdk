<?php declare(strict_types=1);
/*
 * (c) shopware AG <info@shopware.com>
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Shopware\PayPalSDK\Struct\V1;

use OpenApi\Attributes as OA;
use Shopware\PayPalSDK\Struct\Struct;
use Shopware\PayPalSDK\Struct\V1\MerchantIntegrations\Capability;
use Shopware\PayPalSDK\Struct\V1\MerchantIntegrations\CapabilityCollection;
use Shopware\PayPalSDK\Struct\V1\MerchantIntegrations\OauthIntegration;
use Shopware\PayPalSDK\Struct\V1\MerchantIntegrations\OauthIntegrationCollection;
use Shopware\PayPalSDK\Struct\V1\MerchantIntegrations\Product;
use Shopware\PayPalSDK\Struct\V1\MerchantIntegrations\ProductCollection;

#[OA\Schema(
    schema: 'paypal_v1_merchant_integrations',
    required: ['merchant_id', 'payments_receivable', 'legal_name', 'primary_email_confirmed']
)]
class MerchantIntegrations extends Struct
{
    #[OA\Property(property: 'merchant_id', type: 'string')]
    protected string $merchantId;

    #[OA\Property(property: 'tracking_id', type: 'string')]
    protected ?string $trackingId = null;

    #[OA\Property(property: 'products', type: 'array', items: new OA\Items(ref: Product::class))]
    protected ?ProductCollection $products = null;

    #[OA\Property(property: 'capabilities', type: 'array', items: new OA\Items(ref: Capability::class))]
    protected ?CapabilityCollection $capabilities = null;

    #[OA\Property(property: 'oauth_integrations', type: 'array', items: new OA\Items(ref: OauthIntegration::class))]
    protected ?OauthIntegrationCollection $oauthIntegrations = null;

    /** @var string[] */
    #[OA\Property(property: 'granted_permissions', type: 'array', items: new OA\Items(type: 'string'))]
    protected ?array $grantedPermissions = null;

    #[OA\Property(property: 'payments_receivable', type: 'boolean')]
    protected bool $paymentsReceivable;

    #[OA\Property(property: 'legal_name', type: 'string')]
    protected string $legalName;

    #[OA\Property(property: 'primary_email', type: 'string')]
    protected ?string $primaryEmail = null;

    #[OA\Property(property: 'primary_email_confirmed', type: 'boolean')]
    protected bool $primaryEmailConfirmed;

    #[OA\Property(property: 'primary_currency', type: 'string')]
    protected ?string $primaryCurrency = null;

    #[OA\Property(property: 'country', type: 'string')]
    protected ?string $country = null;

    public function getMerchantId(): string
    {
        return $this->merchantId;
    }

    public function setMerchantId(string $merchantId): void
    {
        $this->merchantId = $merchantId;
    }

    public function getTrackingId(): ?string
    {
        return $this->trackingId;
    }

    public function setTrackingId(?string $trackingId): void
    {
        $this->trackingId = $trackingId;
    }

    public function getProducts(): ProductCollection
    {
        return $this->products ??= new ProductCollection();
    }

    public function setProducts(?ProductCollection $products): void
    {
        $this->products = $products;
    }

    public function getCapabilities(): CapabilityCollection
    {
        return $this->capabilities ??= new CapabilityCollection();
    }

    public function setCapabilities(?CapabilityCollection $capabilities): void
    {
        $this->capabilities = $capabilities;
    }

    public function getOauthIntegrations(): OauthIntegrationCollection
    {
        return $this->oauthIntegrations ??= new OauthIntegrationCollection();
    }

    public function setOauthIntegrations(?OauthIntegrationCollection $oauthIntegrations): void
    {
        $this->oauthIntegrations = $oauthIntegrations;
    }

    /**
     * @return string[]
     */
    public function getGrantedPermissions(): array
    {
        return $this->grantedPermissions ?? [];
    }

    /**
     * @param string[] $grantedPermissions
     */
    public function setGrantedPermissions(?array $grantedPermissions): void
    {
        $this->grantedPermissions = $grantedPermissions;
    }

    public function isPaymentsReceivable(): bool
    {
        return $this->paymentsReceivable;
    }

    public function setPaymentsReceivable(bool $paymentsReceivable): void
    {
        $this->paymentsReceivable = $paymentsReceivable;
    }

    public function getLegalName(): string
    {
        return $this->legalName;
    }

    public function setLegalName(string $legalName): void
    {
        $this->legalName = $legalName;
    }

    public function getPrimaryEmail(): ?string
    {
        return $this->primaryEmail;
    }

    public function setPrimaryEmail(?string $primaryEmail): void
    {
        $this->primaryEmail = $primaryEmail;
    }

    public function isPrimaryEmailConfirmed(): bool
    {
        return $this->primaryEmailConfirmed;
    }

    public function setPrimaryEmailConfirmed(bool $primaryEmailConfirmed): void
    {
        $this->primaryEmailConfirmed = $primaryEmailConfirmed;
    }

    public function getPrimaryCurrency(): ?string
    {
        return $this->primaryCurrency;
    }

    public function setPrimaryCurrency(?string $primaryCurrency): void
    {
        $this->primaryCurrency = $primaryCurrency;
    }

    public function getCountry(): ?string
    {
        return $this->country;
    }

    public function setCountry(?string $country): void
    {
        $this->country = $country;
    }

    public function getSpecificCapability(string $name): ?Capability
    {
        foreach (($this->capabilities ?? []) as $capability) {
            if ($capability->getName() === $name) {
                return $capability;
            }
        }

        return null;
    }

    public function getSpecificProduct(string $name): ?Product
    {
        foreach ($this->getProducts() as $product) {
            if ($product->getName() === $name) {
                return $product;
            }
        }

        return null;
    }
}
