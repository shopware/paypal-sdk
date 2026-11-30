<?php declare(strict_types=1);
/*
 * (c) shopware AG <info@shopware.com>
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Shopware\PayPalSDK\Struct\V2\Order\PurchaseUnit\Payments\Refund;

use OpenApi\Attributes as OA;
use Shopware\PayPalSDK\Struct\Struct;
use Shopware\PayPalSDK\Struct\V2\Common\Money;

#[OA\Schema(
    schema: 'paypal_v2_order_purchase_unit_payments_refund_seller_payable_breakdown',
    required: ['gross_amount', 'paypal_fee', 'net_amount', 'total_refunded_amount']
)]
class SellerPayableBreakdown extends Struct
{
    #[OA\Property(property: 'gross_amount', ref: Money::class)]
    protected Money $grossAmount;

    #[OA\Property(property: 'paypal_fee', ref: Money::class)]
    protected Money $paypalFee;

    #[OA\Property(property: 'net_amount', ref: Money::class)]
    protected Money $netAmount;

    #[OA\Property(property: 'total_refunded_amount', ref: Money::class)]
    protected Money $totalRefundedAmount;

    public function getGrossAmount(): Money
    {
        return $this->grossAmount;
    }

    public function setGrossAmount(Money $grossAmount): void
    {
        $this->grossAmount = $grossAmount;
    }

    public function getPaypalFee(): Money
    {
        return $this->paypalFee;
    }

    public function setPaypalFee(Money $paypalFee): void
    {
        $this->paypalFee = $paypalFee;
    }

    public function getNetAmount(): Money
    {
        return $this->netAmount;
    }

    public function setNetAmount(Money $netAmount): void
    {
        $this->netAmount = $netAmount;
    }

    public function getTotalRefundedAmount(): Money
    {
        return $this->totalRefundedAmount;
    }

    public function setTotalRefundedAmount(Money $totalRefundedAmount): void
    {
        $this->totalRefundedAmount = $totalRefundedAmount;
    }
}
