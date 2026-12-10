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

#[OA\Schema(schema: 'paypal_v2_referral_individual_owner_phone', required: ['country_code', 'national_number', 'type'])]
class Phone extends Struct
{
    public const string TYPE_FAX = 'FAX';
    public const string TYPE_HOME = 'HOME';
    public const string TYPE_MOBILE = 'MOBILE';
    public const string TYPE_OTHER = 'OTHER';
    public const string TYPE_PAGER = 'PAGER';
    public const array TYPES = [
        self::TYPE_FAX,
        self::TYPE_HOME,
        self::TYPE_MOBILE,
        self::TYPE_OTHER,
        self::TYPE_PAGER,
    ];

    #[OA\Property(property: 'country_code', type: 'string', minLength: 1, maxLength: 3, pattern: Pattern::PHONE_COUNTRY_CODE)]
    protected string $countryCode;

    #[OA\Property(property: 'national_number', type: 'string', minLength: 1, maxLength: 14, pattern: Pattern::PHONE_NATIONAL_NUMBER)]
    protected string $nationalNumber;

    #[OA\Property(property: 'extension_number', type: 'string', minLength: 1, maxLength: 15, pattern: Pattern::PHONE_EXTENSION)]
    protected ?string $extensionNumber = null;

    #[OA\Property(property: 'type', type: 'string', enum: self::TYPES)]
    protected string $type;

    public function getCountryCode(): string
    {
        return $this->countryCode;
    }

    public function setCountryCode(string $countryCode): void
    {
        $this->countryCode = $countryCode;
    }

    public function getNationalNumber(): string
    {
        return $this->nationalNumber;
    }

    public function setNationalNumber(string $nationalNumber): void
    {
        $this->nationalNumber = $nationalNumber;
    }

    public function getExtensionNumber(): ?string
    {
        return $this->extensionNumber;
    }

    public function setExtensionNumber(?string $extensionNumber): void
    {
        $this->extensionNumber = $extensionNumber;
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
