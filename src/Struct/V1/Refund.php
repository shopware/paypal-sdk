<?php declare(strict_types=1);
/*
 * (c) shopware AG <info@shopware.com>
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Shopware\PayPalSDK\Struct\V1;

use OpenApi\Attributes as OA;
use Shopware\PayPalSDK\Struct\Struct;
use Shopware\PayPalSDK\Struct\V1\Common\Amount;
use Shopware\PayPalSDK\Struct\V1\Common\Link;
use Shopware\PayPalSDK\Struct\V1\Common\LinkCollection;
use Shopware\PayPalSDK\Struct\V1\Common\Value;

#[OA\Schema(
    schema: 'paypal_v1_refund',
    required: [
        'amount',
        'invoice_number',
        'description',
        'reason',
        'id',
        'create_time',
        'update_time',
        'state',
        'refund_from_transaction_fee',
        'total_refunded_amount',
        'refund_from_received_amount',
        'sale_id',
        'capture_id',
        'parent_payment',
    ]
)]
class Refund extends Struct
{
    #[OA\Property(property: 'amount', ref: Amount::class)]
    protected Amount $amount;

    #[OA\Property(property: 'invoice_number', type: 'string')]
    protected string $invoiceNumber;

    #[OA\Property(property: 'description', type: 'string')]
    protected string $description;

    #[OA\Property(property: 'reason', type: 'string')]
    protected string $reason;

    #[OA\Property(property: 'id', type: 'string')]
    protected string $id;

    #[OA\Property(property: 'create_time', type: 'string')]
    protected string $createTime;

    #[OA\Property(property: 'update_time', type: 'string')]
    protected string $updateTime;

    #[OA\Property(property: 'state', type: 'string')]
    protected string $state;

    #[OA\Property(property: 'refund_from_transaction_fee', ref: Value::class)]
    protected Value $refundFromTransactionFee;

    #[OA\Property(property: 'total_refunded_amount', ref: Value::class)]
    protected Value $totalRefundedAmount;

    #[OA\Property(property: 'refund_from_received_amount', ref: Value::class)]
    protected Value $refundFromReceivedAmount;

    #[OA\Property(property: 'sale_id', type: 'string')]
    protected string $saleId;

    #[OA\Property(property: 'capture_id', type: 'string')]
    protected string $captureId;

    #[OA\Property(property: 'parent_payment', type: 'string')]
    protected string $parentPayment;

    #[OA\Property(property: 'links', type: 'array', items: new OA\Items(ref: Link::class))]
    protected ?LinkCollection $links = null;

    public function getAmount(): Amount
    {
        return $this->amount;
    }

    public function setAmount(Amount $amount): void
    {
        $this->amount = $amount;
    }

    public function getInvoiceNumber(): string
    {
        return $this->invoiceNumber;
    }

    public function setInvoiceNumber(string $invoiceNumber): void
    {
        $this->invoiceNumber = $invoiceNumber;
    }

    public function getDescription(): string
    {
        return $this->description;
    }

    public function setDescription(string $description): void
    {
        $this->description = $description;
    }

    public function getReason(): string
    {
        return $this->reason;
    }

    public function setReason(string $reason): void
    {
        $this->reason = $reason;
    }

    public function getId(): string
    {
        return $this->id;
    }

    public function setId(string $id): void
    {
        $this->id = $id;
    }

    public function getCreateTime(): string
    {
        return $this->createTime;
    }

    public function setCreateTime(string $createTime): void
    {
        $this->createTime = $createTime;
    }

    public function getUpdateTime(): string
    {
        return $this->updateTime;
    }

    public function setUpdateTime(string $updateTime): void
    {
        $this->updateTime = $updateTime;
    }

    public function getState(): string
    {
        return $this->state;
    }

    public function setState(string $state): void
    {
        $this->state = $state;
    }

    public function getRefundFromTransactionFee(): Value
    {
        return $this->refundFromTransactionFee;
    }

    public function setRefundFromTransactionFee(Value $refundFromTransactionFee): void
    {
        $this->refundFromTransactionFee = $refundFromTransactionFee;
    }

    public function getTotalRefundedAmount(): Value
    {
        return $this->totalRefundedAmount;
    }

    public function setTotalRefundedAmount(Value $totalRefundedAmount): void
    {
        $this->totalRefundedAmount = $totalRefundedAmount;
    }

    public function getRefundFromReceivedAmount(): Value
    {
        return $this->refundFromReceivedAmount;
    }

    public function setRefundFromReceivedAmount(Value $refundFromReceivedAmount): void
    {
        $this->refundFromReceivedAmount = $refundFromReceivedAmount;
    }

    public function getSaleId(): string
    {
        return $this->saleId;
    }

    public function setSaleId(string $saleId): void
    {
        $this->saleId = $saleId;
    }

    public function getCaptureId(): string
    {
        return $this->captureId;
    }

    public function setCaptureId(string $captureId): void
    {
        $this->captureId = $captureId;
    }

    public function getParentPayment(): string
    {
        return $this->parentPayment;
    }

    public function setParentPayment(string $parentPayment): void
    {
        $this->parentPayment = $parentPayment;
    }

    public function getLinks(): LinkCollection
    {
        return $this->links ??= new LinkCollection();
    }

    public function setLinks(?LinkCollection $links): void
    {
        $this->links = $links;
    }
}
