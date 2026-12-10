<?php declare(strict_types=1);
/*
 * (c) shopware AG <info@shopware.com>
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Shopware\PayPalSDK\Struct\V2\Referral;

use OpenApi\Attributes as OA;
use Shopware\PayPalSDK\Struct\Pattern;
use Shopware\PayPalSDK\Struct\Struct;
use Shopware\PayPalSDK\Struct\V2\Referral\IndividualOwner\Address;
use Shopware\PayPalSDK\Struct\V2\Referral\IndividualOwner\AddressCollection;
use Shopware\PayPalSDK\Struct\V2\Referral\IndividualOwner\BirthDetails;
use Shopware\PayPalSDK\Struct\V2\Referral\IndividualOwner\Name;
use Shopware\PayPalSDK\Struct\V2\Referral\IndividualOwner\NameCollection;
use Shopware\PayPalSDK\Struct\V2\Referral\IndividualOwner\Phone;
use Shopware\PayPalSDK\Struct\V2\Referral\IndividualOwner\PhoneCollection;

#[OA\Schema(schema: 'paypal_v2_referral_individual_owner')]
class IndividualOwner extends Struct
{
    public const string TYPE_PRIMARY = 'PRIMARY';

    #[OA\Property(property: 'names', type: 'array', items: new OA\Items(ref: Name::class), maxItems: 5)]
    protected ?NameCollection $names = null;

    #[OA\Property(property: 'citizenship', type: 'string', minLength: 2, maxLength: 2, pattern: Pattern::COUNTRY_CODE)]
    protected ?string $citizenship = null;

    #[OA\Property(property: 'addresses', type: 'array', items: new OA\Items(ref: Address::class), maxItems: 5)]
    protected ?AddressCollection $addresses = null;

    #[OA\Property(property: 'phones', type: 'array', items: new OA\Items(ref: Phone::class), maxItems: 5)]
    protected ?PhoneCollection $phones = null;

    #[OA\Property(property: 'birth_details', ref: BirthDetails::class)]
    protected ?BirthDetails $birthDetails = null;

    #[OA\Property(property: 'type', type: 'string', enum: [self::TYPE_PRIMARY], minLength: 1, maxLength: 255, pattern: Pattern::UPPER_ALNUM_UNDERSCORE)]
    protected ?string $type = null;

    public function getNames(): NameCollection
    {
        return $this->names ??= new NameCollection();
    }

    public function setNames(?NameCollection $names): void
    {
        $this->names = $names;
    }

    public function getCitizenship(): ?string
    {
        return $this->citizenship;
    }

    public function setCitizenship(?string $citizenship): void
    {
        $this->citizenship = $citizenship;
    }

    public function getAddresses(): AddressCollection
    {
        return $this->addresses ??= new AddressCollection();
    }

    public function setAddresses(?AddressCollection $addresses): void
    {
        $this->addresses = $addresses;
    }

    public function getPhones(): PhoneCollection
    {
        return $this->phones ??= new PhoneCollection();
    }

    public function setPhones(?PhoneCollection $phones): void
    {
        $this->phones = $phones;
    }

    public function getBirthDetails(): ?BirthDetails
    {
        return $this->birthDetails;
    }

    public function setBirthDetails(?BirthDetails $birthDetails): void
    {
        $this->birthDetails = $birthDetails;
    }

    public function getType(): ?string
    {
        return $this->type;
    }

    public function setType(?string $type): void
    {
        $this->type = $type;
    }
}
