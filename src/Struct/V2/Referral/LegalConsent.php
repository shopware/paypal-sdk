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

#[OA\Schema(schema: 'paypal_v2_referral_legal_consent', required: ['type', 'granted'])]
class LegalConsent extends Struct
{
    public const string CONSENT_TYPE_SHARE_DATA = 'SHARE_DATA_CONSENT';

    #[OA\Property(property: 'type', type: 'string', default: self::CONSENT_TYPE_SHARE_DATA, enum: [self::CONSENT_TYPE_SHARE_DATA], minLength: 1, maxLength: 127, pattern: Pattern::UPPER_ALNUM_UNDERSCORE_HYPHEN)]
    protected string $type = self::CONSENT_TYPE_SHARE_DATA;

    #[OA\Property(property: 'granted', type: 'boolean')]
    protected bool $granted;

    public function getType(): string
    {
        return $this->type;
    }

    public function setType(string $type): void
    {
        $this->type = $type;
    }

    public function isGranted(): bool
    {
        return $this->granted;
    }

    public function setGranted(bool $granted): void
    {
        $this->granted = $granted;
    }
}
