<?php declare(strict_types=1);
/*
 * (c) shopware AG <info@shopware.com>
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Shopware\PayPalSDK\Struct\V1\Common;

use OpenApi\Attributes as OA;
use Shopware\PayPalSDK\Struct\Struct;

#[OA\Schema(
    schema: 'paypal_v1_common_details',
    required: ['subtotal']
)]
class Details extends Struct
{
    #[OA\Property(property: 'subtotal', type: 'string')]
    protected string $subtotal;

    #[OA\Property(property: 'shipping', type: 'string')]
    protected ?string $shipping = null;

    #[OA\Property(property: 'tax', type: 'string')]
    protected ?string $tax = null;

    #[OA\Property(property: 'handling_fee', type: 'string')]
    protected ?string $handlingFee = null;

    #[OA\Property(property: 'shipping_discount', type: 'string')]
    protected ?string $shippingDiscount = null;

    #[OA\Property(property: 'discount', type: 'string')]
    protected ?string $discount = null;

    #[OA\Property(property: 'insurance', type: 'string')]
    protected ?string $insurance = null;

    public function getSubtotal(): string
    {
        return $this->subtotal;
    }

    public function setSubtotal(string $subtotal): void
    {
        $this->subtotal = $subtotal;
    }

    public function getShipping(): ?string
    {
        return $this->shipping;
    }

    public function setShipping(?string $shipping): void
    {
        $this->shipping = $shipping;
    }

    public function getTax(): ?string
    {
        return $this->tax;
    }

    public function setTax(?string $tax): void
    {
        $this->tax = $tax;
    }

    public function getHandlingFee(): ?string
    {
        return $this->handlingFee;
    }

    public function setHandlingFee(?string $handlingFee): void
    {
        $this->handlingFee = $handlingFee;
    }

    public function getShippingDiscount(): ?string
    {
        return $this->shippingDiscount;
    }

    public function setShippingDiscount(?string $shippingDiscount): void
    {
        $this->shippingDiscount = $shippingDiscount;
    }

    public function getDiscount(): ?string
    {
        return $this->discount;
    }

    public function setDiscount(?string $discount): void
    {
        $this->discount = $discount;
    }

    public function getInsurance(): ?string
    {
        return $this->insurance;
    }

    public function setInsurance(?string $insurance): void
    {
        $this->insurance = $insurance;
    }
}
