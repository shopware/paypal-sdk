<?php declare(strict_types=1);
/*
 * (c) shopware AG <info@shopware.com>
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Shopware\PayPalSDK\Struct\V1\Disputes\Common;

use OpenApi\Attributes as OA;
use Shopware\PayPalSDK\Struct\Pattern;
use Shopware\PayPalSDK\Struct\Struct;
use Shopware\PayPalSDK\Struct\V1\Common\Money;

#[OA\Schema(
    schema: 'paypal_v1_disputes_common_transaction',
    required: ['buyer_transaction_id', 'buyer', 'seller']
)]
class Transaction extends Struct
{
    #[OA\Property(property: 'buyer_transaction_id', type: 'string', minLength: 1, maxLength: 255, pattern: Pattern::ALNUM_HYPHEN)]
    protected string $buyerTransactionId;

    #[OA\Property(property: 'seller_transaction_id', type: 'string', minLength: 1, maxLength: 255, pattern: Pattern::ALNUM_HYPHEN)]
    protected ?string $sellerTransactionId = null;

    #[OA\Property(property: 'reference_id', type: 'string', minLength: 1, maxLength: 255)]
    protected ?string $referenceId = null;

    #[OA\Property(property: 'create_time', type: 'string', format: 'date-time', minLength: 20, maxLength: 64, pattern: Pattern::DATE_TIME)]
    protected ?string $createTime = null;

    #[OA\Property(property: 'transaction_status', type: 'string', minLength: 1, maxLength: 255, pattern: Pattern::UPPER_ALNUM_UNDERSCORE)]
    protected ?string $transactionStatus = null;

    #[OA\Property(property: 'gross_amount', ref: Money::class)]
    protected ?Money $grossAmount = null;

    #[OA\Property(property: 'invoice_number', type: 'string', minLength: 1, maxLength: 127, pattern: Pattern::ALNUM_COLON_HYPHEN_PIPE)]
    protected ?string $invoiceNumber = null;

    #[OA\Property(property: 'custom', type: 'string', minLength: 1, maxLength: 2000, pattern: Pattern::MULTILINE_TEXT)]
    protected ?string $custom = null;

    #[OA\Property(property: 'buyer', ref: Buyer::class)]
    protected Buyer $buyer;

    #[OA\Property(property: 'seller', ref: Seller::class)]
    protected Seller $seller;

    #[OA\Property(property: 'items', type: 'array', items: new OA\Items(ref: Item::class), minItems: 1, maxItems: 100)]
    protected ?ItemCollection $items = null;

    public function getBuyerTransactionId(): string
    {
        return $this->buyerTransactionId;
    }

    public function setBuyerTransactionId(string $buyerTransactionId): void
    {
        $this->buyerTransactionId = $buyerTransactionId;
    }

    public function getSellerTransactionId(): ?string
    {
        return $this->sellerTransactionId;
    }

    public function setSellerTransactionId(?string $sellerTransactionId): void
    {
        $this->sellerTransactionId = $sellerTransactionId;
    }

    public function getReferenceId(): ?string
    {
        return $this->referenceId;
    }

    public function setReferenceId(?string $referenceId): void
    {
        $this->referenceId = $referenceId;
    }

    public function getCreateTime(): ?string
    {
        return $this->createTime;
    }

    public function setCreateTime(?string $createTime): void
    {
        $this->createTime = $createTime;
    }

    public function getTransactionStatus(): ?string
    {
        return $this->transactionStatus;
    }

    public function setTransactionStatus(?string $transactionStatus): void
    {
        $this->transactionStatus = $transactionStatus;
    }

    public function getGrossAmount(): ?Money
    {
        return $this->grossAmount;
    }

    public function setGrossAmount(?Money $grossAmount): void
    {
        $this->grossAmount = $grossAmount;
    }

    public function getInvoiceNumber(): ?string
    {
        return $this->invoiceNumber;
    }

    public function setInvoiceNumber(?string $invoiceNumber): void
    {
        $this->invoiceNumber = $invoiceNumber;
    }

    public function getCustom(): ?string
    {
        return $this->custom;
    }

    public function setCustom(?string $custom): void
    {
        $this->custom = $custom;
    }

    public function getBuyer(): Buyer
    {
        return $this->buyer;
    }

    public function setBuyer(Buyer $buyer): void
    {
        $this->buyer = $buyer;
    }

    public function getSeller(): Seller
    {
        return $this->seller;
    }

    public function setSeller(Seller $seller): void
    {
        $this->seller = $seller;
    }

    public function getItems(): ItemCollection
    {
        return $this->items ??= new ItemCollection();
    }

    public function setItems(?ItemCollection $items): void
    {
        $this->items = $items;
    }
}
