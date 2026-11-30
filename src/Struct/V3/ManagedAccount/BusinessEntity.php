<?php declare(strict_types=1);
/*
 * (c) shopware AG <info@shopware.com>
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Shopware\PayPalSDK\Struct\V3\ManagedAccount;

use OpenApi\Attributes as OA;
use Shopware\PayPalSDK\Struct\Struct;
use Shopware\PayPalSDK\Struct\V2\Common\Address;
use Shopware\PayPalSDK\Struct\V3\Common\Email;
use Shopware\PayPalSDK\Struct\V3\Common\EmailCollection;
use Shopware\PayPalSDK\Struct\V3\Common\Name;
use Shopware\PayPalSDK\Struct\V3\Common\NameCollection;
use Shopware\PayPalSDK\Struct\V3\Common\PhoneNumber;
use Shopware\PayPalSDK\Struct\V3\Common\PhoneNumberCollection;
use Shopware\PayPalSDK\Struct\V3\ManagedAccount\BusinessEntity\IncorporationDetails;

#[OA\Schema(
    schema: 'paypal_v3_managed_account_business_entity',
    required: ['type', 'merchant_category_code', 'incorporation_details', 'website', 'registered_business_address']
)]
class BusinessEntity extends Struct
{
    #[OA\Property(property: 'type', type: 'string')]
    protected string $type;

    #[OA\Property(property: 'merchant_category_code', type: 'string')]
    protected string $merchantCategoryCode;

    #[OA\Property(property: 'incorporation_details', ref: IncorporationDetails::class)]
    protected IncorporationDetails $incorporationDetails;

    #[OA\Property(property: 'names', type: 'array', items: new OA\Items(ref: Name::class))]
    protected ?NameCollection $names = null;

    #[OA\Property(property: 'emails', type: 'array', items: new OA\Items(ref: Email::class))]
    protected ?EmailCollection $emails = null;

    #[OA\Property(property: 'website', type: 'string')]
    protected string $website;

    #[OA\Property(property: 'registered_business_address', ref: Address::class)]
    protected Address $registeredBusinessAddress;

    #[OA\Property(property: 'phone_numbers', type: 'array', items: new OA\Items(ref: PhoneNumber::class))]
    protected ?PhoneNumberCollection $phoneNumbers = null;

    public function getType(): string
    {
        return $this->type;
    }

    public function setType(string $type): void
    {
        $this->type = $type;
    }

    public function getMerchantCategoryCode(): string
    {
        return $this->merchantCategoryCode;
    }

    public function setMerchantCategoryCode(string $merchantCategoryCode): void
    {
        $this->merchantCategoryCode = $merchantCategoryCode;
    }

    public function getIncorporationDetails(): IncorporationDetails
    {
        return $this->incorporationDetails;
    }

    public function setIncorporationDetails(IncorporationDetails $incorporationDetails): void
    {
        $this->incorporationDetails = $incorporationDetails;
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

    public function getWebsite(): string
    {
        return $this->website;
    }

    public function setWebsite(string $website): void
    {
        $this->website = $website;
    }

    public function getRegisteredBusinessAddress(): Address
    {
        return $this->registeredBusinessAddress;
    }

    public function setRegisteredBusinessAddress(Address $registeredBusinessAddress): void
    {
        $this->registeredBusinessAddress = $registeredBusinessAddress;
    }

    public function getPhoneNumbers(): PhoneNumberCollection
    {
        return $this->phoneNumbers ??= new PhoneNumberCollection();
    }

    public function setPhoneNumbers(?PhoneNumberCollection $phoneNumbers): void
    {
        $this->phoneNumbers = $phoneNumbers;
    }
}
