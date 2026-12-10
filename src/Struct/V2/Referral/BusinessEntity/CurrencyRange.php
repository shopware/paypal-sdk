<?php declare(strict_types=1);
/*
 * (c) shopware AG <info@shopware.com>
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Shopware\PayPalSDK\Struct\V2\Referral\BusinessEntity;

use OpenApi\Attributes as OA;
use Shopware\PayPalSDK\Struct\Struct;
use Shopware\PayPalSDK\Struct\V2\Common\Money;

#[OA\Schema(schema: 'paypal_v2_referral_business_entity_currency_range')]
class CurrencyRange extends Struct
{
    #[OA\Property(property: 'minimum_amount', ref: Money::class)]
    protected ?Money $minimumAmount = null;

    #[OA\Property(property: 'maximum_amount', ref: Money::class)]
    protected ?Money $maximumAmount = null;

    public function getMinimumAmount(): ?Money
    {
        return $this->minimumAmount;
    }

    public function setMinimumAmount(?Money $minimumAmount): void
    {
        $this->minimumAmount = $minimumAmount;
    }

    public function getMaximumAmount(): ?Money
    {
        return $this->maximumAmount;
    }

    public function setMaximumAmount(?Money $maximumAmount): void
    {
        $this->maximumAmount = $maximumAmount;
    }
}
