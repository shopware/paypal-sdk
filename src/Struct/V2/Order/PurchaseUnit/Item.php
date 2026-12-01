<?php declare(strict_types=1);
/*
 * (c) shopware AG <info@shopware.com>
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Shopware\PayPalSDK\Struct\V2\Order\PurchaseUnit;

use OpenApi\Attributes as OA;
use Shopware\PayPalSDK\Struct\Struct;
use Shopware\PayPalSDK\Struct\V2\Common\Money;
use Shopware\PayPalSDK\Util\Utf16;

#[OA\Schema(schema: 'paypal_v2_order_purchase_unit_item', required: ['name', 'unit_amount', 'quantity'])]
class Item extends Struct
{
    /**
     * In UTF-16 code units, see {@see Utf16::truncate()}.
     */
    public const int MAX_LENGTH_NAME = 127;
    public const int MAX_LENGTH_SKU = 127;

    public const string CATEGORY_PHYSICAL_GOODS = 'PHYSICAL_GOODS';
    public const string CATEGORY_DIGITAL_GOODS = 'DIGITAL_GOODS';
    public const string CATEGORY_DONATION = 'DONATION';

    #[OA\Property(property: 'name', type: 'string', maxLength: self::MAX_LENGTH_NAME, minLength: 1)]
    protected string $name;

    #[OA\Property(property: 'unit_amount', ref: Money::class)]
    protected Money $unitAmount;

    #[OA\Property(property: 'tax', ref: Money::class)]
    protected ?Money $tax = null;

    #[OA\Property(property: 'tax_rate', nullable: false, oneOf: [new OA\Schema(type: 'string'), new OA\Schema(type: 'integer'), new OA\Schema(type: 'number')])]
    protected string|int|float|null $taxRate = null;

    #[OA\Property(property: 'category', type: 'string', enum: [self::CATEGORY_PHYSICAL_GOODS, self::CATEGORY_DIGITAL_GOODS, self::CATEGORY_DONATION])]
    protected ?string $category = null;

    #[OA\Property(property: 'quantity', type: 'integer')]
    protected int $quantity;

    #[OA\Property(property: 'sku', type: 'string', maxLength: self::MAX_LENGTH_SKU)]
    protected ?string $sku = null;

    public function getName(): string
    {
        return $this->name;
    }

    /**
     * @throws \LengthException if given parameter is too long
     */
    public function setName(string $name): void
    {
        if (Utf16::length($name) > self::MAX_LENGTH_NAME) {
            throw new \LengthException(
                \sprintf('%s::$name must not be longer than %s UTF-16 code units', self::class, self::MAX_LENGTH_NAME)
            );
        }

        $this->name = $name;
    }

    public function getUnitAmount(): Money
    {
        return $this->unitAmount;
    }

    public function setUnitAmount(Money $unitAmount): void
    {
        $this->unitAmount = $unitAmount;
    }

    public function getTax(): ?Money
    {
        return $this->tax;
    }

    public function setTax(?Money $tax): void
    {
        $this->tax = $tax;
    }

    public function getTaxRate(): float|int|string|null
    {
        return $this->taxRate;
    }

    public function setTaxRate(float|int|string|null $taxRate): void
    {
        $this->taxRate = $taxRate;
    }

    public function getCategory(): ?string
    {
        return $this->category;
    }

    public function setCategory(?string $category): void
    {
        $this->category = $category;
    }

    public function getQuantity(): int
    {
        return $this->quantity;
    }

    public function setQuantity(int|string $quantity): void
    {
        $this->quantity = (int) $quantity;
    }

    public function getSku(): ?string
    {
        return $this->sku;
    }

    /**
     * @throws \LengthException if given parameter is too long
     */
    public function setSku(?string $sku): void
    {
        if ($sku !== null && \mb_strlen($sku) > self::MAX_LENGTH_SKU) {
            throw new \LengthException(
                \sprintf('%s::$sku must not be longer than %s characters', self::class, self::MAX_LENGTH_SKU)
            );
        }

        $this->sku = $sku;
    }
}
