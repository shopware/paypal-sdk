<?php declare(strict_types=1);
/*
 * (c) shopware AG <info@shopware.com>
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Shopware\PayPalSDK\Struct\V2\Order\PurchaseUnit\Amount;

use OpenApi\Attributes as OA;
use Shopware\PayPalSDK\Struct\Struct;
use Shopware\PayPalSDK\Struct\V2\Common\Money;

#[OA\Schema(
    schema: 'paypal_v2_order_purchase_unit_amount_breakdown',
    required: ['item_total']
)]
class Breakdown extends Struct
{
    #[OA\Property(property: 'item_total', ref: Money::class)]
    protected Money $itemTotal;

    #[OA\Property(property: 'shipping', ref: Money::class)]
    protected ?Money $shipping = null;

    #[OA\Property(property: 'handling', ref: Money::class)]
    protected ?Money $handling = null;

    #[OA\Property(property: 'tax_total', ref: Money::class)]
    protected ?Money $taxTotal = null;

    #[OA\Property(property: 'insurance', ref: Money::class)]
    protected ?Money $insurance = null;

    #[OA\Property(property: 'shipping_discount', ref: Money::class)]
    protected ?Money $shippingDiscount = null;

    #[OA\Property(property: 'discount', ref: Money::class)]
    protected ?Money $discount = null;

    public function getItemTotal(): Money
    {
        return $this->itemTotal;
    }

    public function setItemTotal(Money $itemTotal): void
    {
        $this->itemTotal = $itemTotal;
    }

    public function getShipping(): ?Money
    {
        return $this->shipping;
    }

    public function setShipping(?Money $shipping): void
    {
        $this->shipping = $shipping;
    }

    public function getHandling(): ?Money
    {
        return $this->handling;
    }

    public function setHandling(?Money $handling): void
    {
        $this->handling = $handling;
    }

    public function getTaxTotal(): ?Money
    {
        return $this->taxTotal;
    }

    public function setTaxTotal(?Money $taxTotal): void
    {
        $this->taxTotal = $taxTotal;
    }

    public function getInsurance(): ?Money
    {
        return $this->insurance;
    }

    public function setInsurance(?Money $insurance): void
    {
        $this->insurance = $insurance;
    }

    public function getShippingDiscount(): ?Money
    {
        return $this->shippingDiscount;
    }

    public function setShippingDiscount(?Money $shippingDiscount): void
    {
        $this->shippingDiscount = $shippingDiscount;
    }

    public function getDiscount(): ?Money
    {
        return $this->discount;
    }

    public function setDiscount(?Money $discount): void
    {
        $this->discount = $discount;
    }
}
