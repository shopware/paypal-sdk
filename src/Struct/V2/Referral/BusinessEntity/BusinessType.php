<?php declare(strict_types=1);
/*
 * (c) shopware AG <info@shopware.com>
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Shopware\PayPalSDK\Struct\V2\Referral\BusinessEntity;

use OpenApi\Attributes as OA;
use Shopware\PayPalSDK\Struct\Pattern;
use Shopware\PayPalSDK\Struct\Struct;

#[OA\Schema(schema: 'paypal_v2_referral_business_entity_business_type')]
class BusinessType extends Struct
{
    public const string TYPE_ANY_OTHER_BUSINESS_ENTITY = 'ANY_OTHER_BUSINESS_ENTITY';
    public const string TYPE_ASSOCIATION = 'ASSOCIATION';
    public const string TYPE_CORPORATION = 'CORPORATION';
    public const string TYPE_GENERAL_PARTNERSHIP = 'GENERAL_PARTNERSHIP';
    public const string TYPE_GOVERNMENT = 'GOVERNMENT';
    public const string TYPE_INDIVIDUAL = 'INDIVIDUAL';
    public const string TYPE_LIMITED_LIABILITY_PARTNERSHIP = 'LIMITED_LIABILITY_PARTNERSHIP';
    public const string TYPE_LIMITED_LIABILITY_PROPRIETORS = 'LIMITED_LIABILITY_PROPRIETORS';
    public const string TYPE_LIMITED_LIABILITY_PRIVATE_CORPORATION = 'LIMITED_LIABILITY_PRIVATE_CORPORATION';
    public const string TYPE_LIMITED_PARTNERSHIP = 'LIMITED_PARTNERSHIP';
    public const string TYPE_LIMITED_PARTNERSHIP_PRIVATE_CORPORATION = 'LIMITED_PARTNERSHIP_PRIVATE_CORPORATION';
    public const string TYPE_NONPROFIT = 'NONPROFIT';
    public const string TYPE_ONLY_BUY_OR_SEND_MONEY = 'ONLY_BUY_OR_SEND_MONEY';
    public const string TYPE_OTHER_CORPORATE_BODY = 'OTHER_CORPORATE_BODY';
    public const string TYPE_PARTNERSHIP = 'PARTNERSHIP';
    public const string TYPE_PRIVATE_PARTNERSHIP = 'PRIVATE_PARTNERSHIP';
    public const string TYPE_PROPRIETORSHIP = 'PROPRIETORSHIP';
    public const string TYPE_PROPRIETORSHIP_CRAFTSMAN = 'PROPRIETORSHIP_CRAFTSMAN';
    public const string TYPE_PROPRIETORY_COMPANY = 'PROPRIETORY_COMPANY';
    public const string TYPE_PRIVATE_CORPORATION = 'PRIVATE_CORPORATION';
    public const string TYPE_PUBLIC_COMPANY = 'PUBLIC_COMPANY';
    public const string TYPE_PUBLIC_CORPORATION = 'PUBLIC_CORPORATION';
    public const string TYPE_PUBLIC_PARTNERSHIP = 'PUBLIC_PARTNERSHIP';
    public const string TYPE_REGISTERED_COOPERATIVE = 'REGISTERED_COOPERATIVE';
    public const array TYPES = [
        self::TYPE_ANY_OTHER_BUSINESS_ENTITY,
        self::TYPE_ASSOCIATION,
        self::TYPE_CORPORATION,
        self::TYPE_GENERAL_PARTNERSHIP,
        self::TYPE_GOVERNMENT,
        self::TYPE_INDIVIDUAL,
        self::TYPE_LIMITED_LIABILITY_PARTNERSHIP,
        self::TYPE_LIMITED_LIABILITY_PROPRIETORS,
        self::TYPE_LIMITED_LIABILITY_PRIVATE_CORPORATION,
        self::TYPE_LIMITED_PARTNERSHIP,
        self::TYPE_LIMITED_PARTNERSHIP_PRIVATE_CORPORATION,
        self::TYPE_NONPROFIT,
        self::TYPE_ONLY_BUY_OR_SEND_MONEY,
        self::TYPE_OTHER_CORPORATE_BODY,
        self::TYPE_PARTNERSHIP,
        self::TYPE_PRIVATE_PARTNERSHIP,
        self::TYPE_PROPRIETORSHIP,
        self::TYPE_PROPRIETORSHIP_CRAFTSMAN,
        self::TYPE_PROPRIETORY_COMPANY,
        self::TYPE_PRIVATE_CORPORATION,
        self::TYPE_PUBLIC_COMPANY,
        self::TYPE_PUBLIC_CORPORATION,
        self::TYPE_PUBLIC_PARTNERSHIP,
        self::TYPE_REGISTERED_COOPERATIVE,
    ];
    public const string SUBTYPE_ASSO_TYPE_INCORPORATED = 'ASSO_TYPE_INCORPORATED';
    public const string SUBTYPE_ASSO_TYPE_NON_INCORPORATED = 'ASSO_TYPE_NON_INCORPORATED';
    public const string SUBTYPE_GOVT_TYPE_ENTITY = 'GOVT_TYPE_ENTITY';
    public const string SUBTYPE_GOVT_TYPE_EMANATION = 'GOVT_TYPE_EMANATION';
    public const string SUBTYPE_GOVT_TYPE_ESTD_COMM = 'GOVT_TYPE_ESTD_COMM';
    public const string SUBTYPE_GOVT_TYPE_ESTD_FC = 'GOVT_TYPE_ESTD_FC';
    public const string SUBTYPE_GOVT_TYPE_ESTD_ST_TR = 'GOVT_TYPE_ESTD_ST_TR';
    public const array SUBTYPES = [
        self::SUBTYPE_ASSO_TYPE_INCORPORATED,
        self::SUBTYPE_ASSO_TYPE_NON_INCORPORATED,
        self::SUBTYPE_GOVT_TYPE_ENTITY,
        self::SUBTYPE_GOVT_TYPE_EMANATION,
        self::SUBTYPE_GOVT_TYPE_ESTD_COMM,
        self::SUBTYPE_GOVT_TYPE_ESTD_FC,
        self::SUBTYPE_GOVT_TYPE_ESTD_ST_TR,
    ];

    #[OA\Property(property: 'type', type: 'string', enum: self::TYPES, minLength: 1, maxLength: 255, pattern: Pattern::UPPER_ALNUM_UNDERSCORE)]
    protected ?string $type = null;

    #[OA\Property(property: 'subtype', type: 'string', enum: self::SUBTYPES, minLength: 1, maxLength: 255, pattern: Pattern::UPPER_ALNUM_UNDERSCORE)]
    protected ?string $subtype = null;

    public function getType(): ?string
    {
        return $this->type;
    }

    public function setType(?string $type): void
    {
        $this->type = $type;
    }

    public function getSubtype(): ?string
    {
        return $this->subtype;
    }

    public function setSubtype(?string $subtype): void
    {
        $this->subtype = $subtype;
    }
}
