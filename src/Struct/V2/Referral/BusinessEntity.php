<?php declare(strict_types=1);
/*
 * (c) shopware AG <info@shopware.com>
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Shopware\PayPalSDK\Struct\V2\Referral;

use OpenApi\Attributes as OA;
use Shopware\PayPalSDK\Struct\Struct;
use Shopware\PayPalSDK\Struct\V2\Referral\BusinessEntity\Address;
use Shopware\PayPalSDK\Struct\V2\Referral\BusinessEntity\AddressCollection;
use Shopware\PayPalSDK\Struct\V2\Referral\BusinessEntity\BusinessIndustry;
use Shopware\PayPalSDK\Struct\V2\Referral\BusinessEntity\BusinessType;
use Shopware\PayPalSDK\Struct\V2\Referral\BusinessEntity\CurrencyRange;
use Shopware\PayPalSDK\Struct\V2\Referral\BusinessEntity\Email;
use Shopware\PayPalSDK\Struct\V2\Referral\BusinessEntity\EmailCollection;
use Shopware\PayPalSDK\Struct\V2\Referral\BusinessEntity\Name;
use Shopware\PayPalSDK\Struct\V2\Referral\BusinessEntity\NameCollection;
use Shopware\PayPalSDK\Struct\V2\Referral\BusinessEntity\Phone;
use Shopware\PayPalSDK\Struct\V2\Referral\BusinessEntity\PhoneCollection;

#[OA\Schema(schema: 'paypal_v2_referral_business_entity')]
class BusinessEntity extends Struct
{
    #[OA\Property(property: 'addresses', type: 'array', items: new OA\Items(ref: Address::class), maxItems: 5)]
    protected ?AddressCollection $addresses = null;

    #[OA\Property(property: 'names', type: 'array', items: new OA\Items(ref: Name::class), maxItems: 5)]
    protected ?NameCollection $names = null;

    #[OA\Property(property: 'emails', type: 'array', items: new OA\Items(ref: Email::class), maxItems: 5)]
    protected ?EmailCollection $emails = null;

    #[OA\Property(property: 'website', type: 'string', format: 'uri', minLength: 1, maxLength: 50)]
    protected ?string $website = null;

    #[OA\Property(property: 'phones', type: 'array', items: new OA\Items(ref: Phone::class), maxItems: 5)]
    protected ?PhoneCollection $phones = null;

    #[OA\Property(property: 'business_type', ref: BusinessType::class)]
    protected ?BusinessType $businessType = null;

    #[OA\Property(property: 'business_industry', ref: BusinessIndustry::class)]
    protected ?BusinessIndustry $businessIndustry = null;

    #[OA\Property(property: 'annual_sales_volume_range', ref: CurrencyRange::class)]
    protected ?CurrencyRange $annualSalesVolumeRange = null;

    #[OA\Property(property: 'average_monthly_volume_range', ref: CurrencyRange::class)]
    protected ?CurrencyRange $averageMonthlyVolumeRange = null;

    #[OA\Property(property: 'business_description', type: 'string', minLength: 1, maxLength: 256)]
    protected ?string $businessDescription = null;

    public function getAddresses(): AddressCollection
    {
        return $this->addresses ??= new AddressCollection();
    }

    public function setAddresses(?AddressCollection $addresses): void
    {
        $this->addresses = $addresses;
    }

    public function getNames(): NameCollection
    {
        return $this->names ??= new NameCollection();
    }

    public function setNames(?NameCollection $names): void
    {
        $this->names = $names;
    }

    public function getEmails(): EmailCollection
    {
        return $this->emails ??= new EmailCollection();
    }

    public function setEmails(?EmailCollection $emails): void
    {
        $this->emails = $emails;
    }

    public function getWebsite(): ?string
    {
        return $this->website;
    }

    public function setWebsite(?string $website): void
    {
        $this->website = $website;
    }

    public function getPhones(): PhoneCollection
    {
        return $this->phones ??= new PhoneCollection();
    }

    public function setPhones(?PhoneCollection $phones): void
    {
        $this->phones = $phones;
    }

    public function getBusinessType(): ?BusinessType
    {
        return $this->businessType;
    }

    public function setBusinessType(?BusinessType $businessType): void
    {
        $this->businessType = $businessType;
    }

    public function getBusinessIndustry(): ?BusinessIndustry
    {
        return $this->businessIndustry;
    }

    public function setBusinessIndustry(?BusinessIndustry $businessIndustry): void
    {
        $this->businessIndustry = $businessIndustry;
    }

    public function getAnnualSalesVolumeRange(): ?CurrencyRange
    {
        return $this->annualSalesVolumeRange;
    }

    public function setAnnualSalesVolumeRange(?CurrencyRange $annualSalesVolumeRange): void
    {
        $this->annualSalesVolumeRange = $annualSalesVolumeRange;
    }

    public function getAverageMonthlyVolumeRange(): ?CurrencyRange
    {
        return $this->averageMonthlyVolumeRange;
    }

    public function setAverageMonthlyVolumeRange(?CurrencyRange $averageMonthlyVolumeRange): void
    {
        $this->averageMonthlyVolumeRange = $averageMonthlyVolumeRange;
    }

    public function getBusinessDescription(): ?string
    {
        return $this->businessDescription;
    }

    public function setBusinessDescription(?string $businessDescription): void
    {
        $this->businessDescription = $businessDescription;
    }
}
