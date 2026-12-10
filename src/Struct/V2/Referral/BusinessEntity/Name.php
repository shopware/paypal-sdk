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

#[OA\Schema(schema: 'paypal_v2_referral_business_entity_name', required: ['type'])]
class Name extends Struct
{
    public const string TYPE_DOING_BUSINESS_AS = 'DOING_BUSINESS_AS';
    public const string TYPE_LEGAL_NAME = 'LEGAL_NAME';

    #[OA\Property(property: 'business_name', type: 'string', maxLength: 300)]
    protected ?string $businessName = null;

    #[OA\Property(property: 'type', type: 'string', enum: [self::TYPE_DOING_BUSINESS_AS, self::TYPE_LEGAL_NAME], minLength: 1, maxLength: 255, pattern: Pattern::UPPER_ALNUM_UNDERSCORE)]
    protected string $type;

    public function getBusinessName(): ?string
    {
        return $this->businessName;
    }

    public function setBusinessName(?string $businessName): void
    {
        $this->businessName = $businessName;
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
