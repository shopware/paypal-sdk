<?php declare(strict_types=1);
/*
 * (c) shopware AG <info@shopware.com>
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Shopware\PayPalSDK\Struct\V2;

use OpenApi\Attributes as OA;
use Shopware\PayPalSDK\Struct\Pattern;
use Shopware\PayPalSDK\Struct\Struct;
use Shopware\PayPalSDK\Struct\V2\Common\Link;
use Shopware\PayPalSDK\Struct\V2\Common\LinkCollection;
use Shopware\PayPalSDK\Struct\V2\Referral\BusinessEntity;
use Shopware\PayPalSDK\Struct\V2\Referral\FinancialInstruments;
use Shopware\PayPalSDK\Struct\V2\Referral\IndividualOwner;
use Shopware\PayPalSDK\Struct\V2\Referral\IndividualOwnerCollection;
use Shopware\PayPalSDK\Struct\V2\Referral\LegalConsent;
use Shopware\PayPalSDK\Struct\V2\Referral\LegalConsentCollection;
use Shopware\PayPalSDK\Struct\V2\Referral\Operation;
use Shopware\PayPalSDK\Struct\V2\Referral\OperationCollection;
use Shopware\PayPalSDK\Struct\V2\Referral\PartnerConfigOverride;

#[OA\Schema(
    schema: 'paypal_v2_referral',
    required: ['business_entity', 'preferred_language_code', 'tracking_id', 'partner_config_override', 'legal_country_code']
)]
class Referral extends Struct
{
    public const string PRODUCT_TYPE_PPCP = 'PPCP';
    public const string PRODUCT_TYPE_PAYMENT_METHODS = 'PAYMENT_METHODS';
    public const string PRODUCT_TYPE_ADVANCED_VAULTING = 'ADVANCED_VAULTING';
    public const string PRODUCT_TYPE_KLARNA = 'KLARNA';
    public const string PRODUCT_TYPE_SWISH = 'SWISH';
    public const string PRODUCT_TYPE_SEPA = 'SEPA';

    public const string CAPABILITY_PAYPAL_WALLET_VAULTING_ADVANCED = 'PAYPAL_WALLET_VAULTING_ADVANCED';
    public const string CAPABILITY_PAY_UPON_INVOICE = 'PAY_UPON_INVOICE';
    public const string CAPABILITY_APPLE_PAY = 'APPLE_PAY';
    public const string CAPABILITY_GOOGLE_PAY = 'GOOGLE_PAY';

    #[OA\Property(property: 'business_entity', ref: BusinessEntity::class)]
    protected BusinessEntity $businessEntity;

    #[OA\Property(property: 'individual_owners', type: 'array', items: new OA\Items(ref: IndividualOwner::class), maxItems: 2)]
    protected ?IndividualOwnerCollection $individualOwners = null;

    #[OA\Property(property: 'email', type: 'string', minLength: 3, maxLength: 254, pattern: Pattern::LOOSE_EMAIL_ADDRESS, format: 'email')]
    protected ?string $email = null;

    #[OA\Property(property: 'preferred_language_code', type: 'string', minLength: 2, maxLength: 10, pattern: Pattern::LANGUAGE_ALPHA_REGION)]
    protected string $preferredLanguageCode;

    #[OA\Property(property: 'tracking_id', type: 'string', minLength: 1, maxLength: 127)]
    protected string $trackingId;

    #[OA\Property(property: 'partner_config_override', ref: PartnerConfigOverride::class)]
    protected PartnerConfigOverride $partnerConfigOverride;

    #[OA\Property(property: 'financial_instruments', ref: FinancialInstruments::class)]
    protected ?FinancialInstruments $financialInstruments = null;

    #[OA\Property(property: 'operations', type: 'array', items: new OA\Items(ref: Operation::class), minItems: 1, maxItems: 5)]
    protected ?OperationCollection $operations = null;

    /** @var string[] */
    #[OA\Property(property: 'products', type: 'array', items: new OA\Items(type: 'string'), minItems: 1, maxItems: 5)]
    protected ?array $products = null;

    /** @var string[] */
    #[OA\Property(property: 'capabilities', type: 'array', items: new OA\Items(type: 'string'), minItems: 1, maxItems: 5)]
    protected ?array $capabilities = null;

    #[OA\Property(property: 'legal_consents', type: 'array', items: new OA\Items(ref: LegalConsent::class), minItems: 1, maxItems: 5)]
    protected ?LegalConsentCollection $legalConsents = null;

    #[OA\Property(property: 'links', type: 'array', items: new OA\Items(ref: Link::class), minItems: 1, maxItems: 10)]
    protected ?LinkCollection $links = null;

    #[OA\Property(property: 'legal_country_code', type: 'string', minLength: 2, maxLength: 2, pattern: Pattern::COUNTRY_CODE)]
    protected string $legalCountryCode;

    public function getBusinessEntity(): BusinessEntity
    {
        return $this->businessEntity;
    }

    public function setBusinessEntity(BusinessEntity $businessEntity): void
    {
        $this->businessEntity = $businessEntity;
    }

    public function getIndividualOwners(): IndividualOwnerCollection
    {
        return $this->individualOwners ??= new IndividualOwnerCollection();
    }

    public function setIndividualOwners(?IndividualOwnerCollection $individualOwners): void
    {
        $this->individualOwners = $individualOwners;
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function setEmail(?string $email): void
    {
        $this->email = $email;
    }

    public function getPreferredLanguageCode(): string
    {
        return $this->preferredLanguageCode;
    }

    public function setPreferredLanguageCode(string $preferredLanguageCode): void
    {
        $this->preferredLanguageCode = $preferredLanguageCode;
    }

    public function getTrackingId(): string
    {
        return $this->trackingId;
    }

    public function setTrackingId(string $trackingId): void
    {
        $this->trackingId = $trackingId;
    }

    public function getPartnerConfigOverride(): PartnerConfigOverride
    {
        return $this->partnerConfigOverride;
    }

    public function setPartnerConfigOverride(PartnerConfigOverride $partnerConfigOverride): void
    {
        $this->partnerConfigOverride = $partnerConfigOverride;
    }

    public function getFinancialInstruments(): ?FinancialInstruments
    {
        return $this->financialInstruments;
    }

    public function setFinancialInstruments(?FinancialInstruments $financialInstruments): void
    {
        $this->financialInstruments = $financialInstruments;
    }

    public function getOperations(): OperationCollection
    {
        return $this->operations ??= new OperationCollection();
    }

    public function setOperations(?OperationCollection $operations): void
    {
        $this->operations = $operations;
    }

    /**
     * @return string[]
     */
    public function getProducts(): array
    {
        return $this->products ?? [];
    }

    /**
     * @param string[] $products
     */
    public function setProducts(?array $products): void
    {
        $this->products = $products;
    }

    public function addProduct(string $product): void
    {
        $this->products[] = $product;
    }

    /**
     * @return string[]
     */
    public function getCapabilities(): array
    {
        return $this->capabilities ?? [];
    }

    /**
     * @param string[] $capabilities
     */
    public function setCapabilities(?array $capabilities): void
    {
        $this->capabilities = $capabilities;
    }

    public function getLegalConsents(): LegalConsentCollection
    {
        return $this->legalConsents ??= new LegalConsentCollection();
    }

    public function setLegalConsents(?LegalConsentCollection $legalConsents): void
    {
        $this->legalConsents = $legalConsents;
    }

    public function getLinks(): LinkCollection
    {
        return $this->links ??= new LinkCollection();
    }

    public function setLinks(?LinkCollection $links): void
    {
        $this->links = $links;
    }

    public function getLegalCountryCode(): string
    {
        return $this->legalCountryCode;
    }

    public function setLegalCountryCode(string $legalCountryCode): void
    {
        $this->legalCountryCode = $legalCountryCode;
    }
}
