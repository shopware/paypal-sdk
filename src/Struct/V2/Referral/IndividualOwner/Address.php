<?php declare(strict_types=1);
/*
 * (c) shopware AG <info@shopware.com>
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Shopware\PayPalSDK\Struct\V2\Referral\IndividualOwner;

use OpenApi\Attributes as OA;
use Shopware\PayPalSDK\Struct\Pattern;
use Shopware\PayPalSDK\Struct\Struct;

#[OA\Schema(schema: 'paypal_v2_referral_individual_owner_address', required: ['country_code', 'type'])]
class Address extends Struct
{
    public const string TYPE_HOME = 'HOME';

    #[OA\Property(property: 'address_line_1', type: 'string', maxLength: 300)]
    protected ?string $addressLine1 = null;

    #[OA\Property(property: 'address_line_2', type: 'string', maxLength: 300)]
    protected ?string $addressLine2 = null;

    #[OA\Property(property: 'admin_area_2', type: 'string', maxLength: 120)]
    protected ?string $adminArea2 = null;

    #[OA\Property(property: 'admin_area_1', type: 'string', maxLength: 300)]
    protected ?string $adminArea1 = null;

    #[OA\Property(property: 'postal_code', type: 'string', maxLength: 60)]
    protected ?string $postalCode = null;

    #[OA\Property(property: 'country_code', type: 'string', minLength: 2, maxLength: 2, pattern: Pattern::COUNTRY_CODE)]
    protected string $countryCode;

    #[OA\Property(property: 'type', type: 'string', default: self::TYPE_HOME, enum: [self::TYPE_HOME], minLength: 1, maxLength: 255, pattern: Pattern::UPPER_ALNUM_UNDERSCORE)]
    protected string $type = self::TYPE_HOME;

    public function getAddressLine1(): ?string
    {
        return $this->addressLine1;
    }

    public function setAddressLine1(?string $addressLine1): void
    {
        $this->addressLine1 = $addressLine1;
    }

    public function getAddressLine2(): ?string
    {
        return $this->addressLine2;
    }

    public function setAddressLine2(?string $addressLine2): void
    {
        $this->addressLine2 = $addressLine2;
    }

    public function getAdminArea2(): ?string
    {
        return $this->adminArea2;
    }

    public function setAdminArea2(?string $adminArea2): void
    {
        $this->adminArea2 = $adminArea2;
    }

    public function getAdminArea1(): ?string
    {
        return $this->adminArea1;
    }

    public function setAdminArea1(?string $adminArea1): void
    {
        $this->adminArea1 = $adminArea1;
    }

    public function getPostalCode(): ?string
    {
        return $this->postalCode;
    }

    public function setPostalCode(?string $postalCode): void
    {
        $this->postalCode = $postalCode;
    }

    public function getCountryCode(): string
    {
        return $this->countryCode;
    }

    public function setCountryCode(string $countryCode): void
    {
        $this->countryCode = $countryCode;
    }

    public function getType(): string
    {
        return $this->type;
    }

    public function setType(string $type): void
    {
        $this->type = $type;
    }
}
