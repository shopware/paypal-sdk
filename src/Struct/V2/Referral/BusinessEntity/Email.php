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

#[OA\Schema(schema: 'paypal_v2_referral_business_entity_email', required: ['email', 'type'])]
class Email extends Struct
{
    public const string TYPE_CUSTOMER_SERVICE = 'CUSTOMER_SERVICE';

    #[OA\Property(property: 'type', type: 'string', default: self::TYPE_CUSTOMER_SERVICE, enum: [self::TYPE_CUSTOMER_SERVICE], minLength: 1, maxLength: 50, pattern: Pattern::UPPER_ALNUM_UNDERSCORE)]
    protected string $type = self::TYPE_CUSTOMER_SERVICE;

    #[OA\Property(property: 'email', type: 'string', minLength: 3, maxLength: 254, pattern: Pattern::LOOSE_EMAIL_ADDRESS, format: 'email')]
    protected string $email;

    public function getType(): string
    {
        return $this->type;
    }

    public function setType(string $type): void
    {
        $this->type = $type;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function setEmail(string $email): void
    {
        $this->email = $email;
    }
}
