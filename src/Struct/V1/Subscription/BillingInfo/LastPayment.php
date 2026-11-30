<?php declare(strict_types=1);
/*
 * (c) shopware AG <info@shopware.com>
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Shopware\PayPalSDK\Struct\V1\Subscription\BillingInfo;

use OpenApi\Attributes as OA;
use Shopware\PayPalSDK\Struct\Struct;
use Shopware\PayPalSDK\Struct\V1\Common\Money;

/**
 * @experimental
 */
#[OA\Schema(schema: 'paypal_v1_subscription_billing_info_last_payment', required: ['amount', 'time'])]
class LastPayment extends Struct
{
    #[OA\Property(property: 'amount', ref: Money::class)]
    protected Money $amount;

    #[OA\Property(property: 'time', type: 'string')]
    protected string $time;

    public function getAmount(): Money
    {
        return $this->amount;
    }

    public function setAmount(Money $amount): void
    {
        $this->amount = $amount;
    }

    public function getTime(): string
    {
        return $this->time;
    }

    public function setTime(string $time): void
    {
        $this->time = $time;
    }
}
