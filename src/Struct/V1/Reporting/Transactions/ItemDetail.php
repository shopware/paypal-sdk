<?php declare(strict_types=1);
/*
 * (c) shopware AG <info@shopware.com>
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Shopware\PayPalSDK\Struct\V1\Reporting\Transactions;

use OpenApi\Attributes as OA;
use Shopware\PayPalSDK\Struct\Pattern;
use Shopware\PayPalSDK\Struct\Struct;
use Shopware\PayPalSDK\Struct\V1\Reporting\Money;

#[OA\Schema(schema: 'paypal_v1_reporting_transactions_item_detail')]
class ItemDetail extends Struct
{
    #[OA\Property(property: 'item_code', type: 'string', minLength: 1, maxLength: 1000, pattern: Pattern::TEXT)]
    protected ?string $itemCode = null;

    #[OA\Property(property: 'item_name', type: 'string', minLength: 1, maxLength: 200, pattern: Pattern::TEXT)]
    protected ?string $itemName = null;

    #[OA\Property(property: 'item_description', type: 'string', minLength: 1, maxLength: 2000, pattern: Pattern::TEXT)]
    protected ?string $itemDescription = null;

    #[OA\Property(property: 'item_options', type: 'string', minLength: 1, maxLength: 4000, pattern: Pattern::TEXT)]
    protected ?string $itemOptions = null;

    #[OA\Property(property: 'item_quantity', type: 'string', minLength: 1, maxLength: 4000, pattern: Pattern::TEXT)]
    protected ?string $itemQuantity = null;

    #[OA\Property(property: 'item_unit_price', ref: Money::class)]
    protected ?Money $itemUnitPrice = null;

    #[OA\Property(property: 'item_amount', ref: Money::class)]
    protected ?Money $itemAmount = null;

    #[OA\Property(property: 'discount_amount', ref: Money::class)]
    protected ?Money $discountAmount = null;

    #[OA\Property(property: 'adjustment_amount', ref: Money::class)]
    protected ?Money $adjustmentAmount = null;

    #[OA\Property(property: 'gift_wrap_amount', ref: Money::class)]
    protected ?Money $giftWrapAmount = null;

    #[OA\Property(property: 'tax_percentage', type: 'string', pattern: Pattern::DECIMAL)]
    protected ?string $taxPercentage = null;

    #[OA\Property(property: 'tax_amounts', type: 'array', items: new OA\Items(ref: TaxAmount::class), minItems: 1)]
    protected ?TaxAmountCollection $taxAmounts = null;

    #[OA\Property(property: 'basic_shipping_amount', ref: Money::class)]
    protected ?Money $basicShippingAmount = null;

    #[OA\Property(property: 'extra_shipping_amount', ref: Money::class)]
    protected ?Money $extraShippingAmount = null;

    #[OA\Property(property: 'handling_amount', ref: Money::class)]
    protected ?Money $handlingAmount = null;

    #[OA\Property(property: 'insurance_amount', ref: Money::class)]
    protected ?Money $insuranceAmount = null;

    #[OA\Property(property: 'total_item_amount', ref: Money::class)]
    protected ?Money $totalItemAmount = null;

    #[OA\Property(property: 'invoice_number', type: 'string', minLength: 1, maxLength: 200, pattern: Pattern::TEXT)]
    protected ?string $invoiceNumber = null;

    #[OA\Property(property: 'checkout_options', type: 'array', items: new OA\Items(ref: CheckoutOption::class), minItems: 1)]
    protected ?CheckoutOptionCollection $checkoutOptions = null;

    public function getItemCode(): ?string
    {
        return $this->itemCode;
    }

    public function setItemCode(?string $itemCode): void
    {
        $this->itemCode = $itemCode;
    }

    public function getItemName(): ?string
    {
        return $this->itemName;
    }

    public function setItemName(?string $itemName): void
    {
        $this->itemName = $itemName;
    }

    public function getItemDescription(): ?string
    {
        return $this->itemDescription;
    }

    public function setItemDescription(?string $itemDescription): void
    {
        $this->itemDescription = $itemDescription;
    }

    public function getItemOptions(): ?string
    {
        return $this->itemOptions;
    }

    public function setItemOptions(?string $itemOptions): void
    {
        $this->itemOptions = $itemOptions;
    }

    public function getItemQuantity(): ?string
    {
        return $this->itemQuantity;
    }

    public function setItemQuantity(?string $itemQuantity): void
    {
        $this->itemQuantity = $itemQuantity;
    }

    public function getItemUnitPrice(): ?Money
    {
        return $this->itemUnitPrice;
    }

    public function setItemUnitPrice(?Money $itemUnitPrice): void
    {
        $this->itemUnitPrice = $itemUnitPrice;
    }

    public function getItemAmount(): ?Money
    {
        return $this->itemAmount;
    }

    public function setItemAmount(?Money $itemAmount): void
    {
        $this->itemAmount = $itemAmount;
    }

    public function getDiscountAmount(): ?Money
    {
        return $this->discountAmount;
    }

    public function setDiscountAmount(?Money $discountAmount): void
    {
        $this->discountAmount = $discountAmount;
    }

    public function getAdjustmentAmount(): ?Money
    {
        return $this->adjustmentAmount;
    }

    public function setAdjustmentAmount(?Money $adjustmentAmount): void
    {
        $this->adjustmentAmount = $adjustmentAmount;
    }

    public function getGiftWrapAmount(): ?Money
    {
        return $this->giftWrapAmount;
    }

    public function setGiftWrapAmount(?Money $giftWrapAmount): void
    {
        $this->giftWrapAmount = $giftWrapAmount;
    }

    public function getTaxPercentage(): ?string
    {
        return $this->taxPercentage;
    }

    public function setTaxPercentage(?string $taxPercentage): void
    {
        $this->taxPercentage = $taxPercentage;
    }

    public function getTaxAmounts(): TaxAmountCollection
    {
        return $this->taxAmounts ??= new TaxAmountCollection();
    }

    public function setTaxAmounts(?TaxAmountCollection $taxAmounts): void
    {
        $this->taxAmounts = $taxAmounts;
    }

    public function getBasicShippingAmount(): ?Money
    {
        return $this->basicShippingAmount;
    }

    public function setBasicShippingAmount(?Money $basicShippingAmount): void
    {
        $this->basicShippingAmount = $basicShippingAmount;
    }

    public function getExtraShippingAmount(): ?Money
    {
        return $this->extraShippingAmount;
    }

    public function setExtraShippingAmount(?Money $extraShippingAmount): void
    {
        $this->extraShippingAmount = $extraShippingAmount;
    }

    public function getHandlingAmount(): ?Money
    {
        return $this->handlingAmount;
    }

    public function setHandlingAmount(?Money $handlingAmount): void
    {
        $this->handlingAmount = $handlingAmount;
    }

    public function getInsuranceAmount(): ?Money
    {
        return $this->insuranceAmount;
    }

    public function setInsuranceAmount(?Money $insuranceAmount): void
    {
        $this->insuranceAmount = $insuranceAmount;
    }

    public function getTotalItemAmount(): ?Money
    {
        return $this->totalItemAmount;
    }

    public function setTotalItemAmount(?Money $totalItemAmount): void
    {
        $this->totalItemAmount = $totalItemAmount;
    }

    public function getInvoiceNumber(): ?string
    {
        return $this->invoiceNumber;
    }

    public function setInvoiceNumber(?string $invoiceNumber): void
    {
        $this->invoiceNumber = $invoiceNumber;
    }

    public function getCheckoutOptions(): CheckoutOptionCollection
    {
        return $this->checkoutOptions ??= new CheckoutOptionCollection();
    }

    public function setCheckoutOptions(?CheckoutOptionCollection $checkoutOptions): void
    {
        $this->checkoutOptions = $checkoutOptions;
    }
}
