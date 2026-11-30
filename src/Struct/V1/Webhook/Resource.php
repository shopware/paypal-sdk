<?php declare(strict_types=1);
/*
 * (c) shopware AG <info@shopware.com>
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Shopware\PayPalSDK\Struct\V1\Webhook;

use OpenApi\Attributes as OA;
use Shopware\PayPalSDK\Struct\Struct;
use Shopware\PayPalSDK\Struct\V1\Common\Amount;
use Shopware\PayPalSDK\Struct\V1\Common\Link;
use Shopware\PayPalSDK\Struct\V1\Common\LinkCollection;
use Shopware\PayPalSDK\Struct\V1\Common\Value;

#[OA\Schema(
    schema: 'paypal_v1_webhook_resource',
    required: [
        'id',
        'update_time',
        'amount',
        'payment_mode',
        'create_time',
        'clearing_time',
        'protection_eligibility_type',
        'protection_eligibility',
        'transaction_fee',
        'invoice_number',
        'state',
    ]
)]
class Resource extends Struct
{
    #[OA\Property(property: 'id', type: 'string')]
    protected string $id;

    #[OA\Property(property: 'parent_payment', type: 'string')]
    protected ?string $parentPayment = null;

    #[OA\Property(property: 'billing_agreement_id', type: 'string')]
    protected ?string $billingAgreementId = null;

    #[OA\Property(property: 'sale_id', type: 'string')]
    protected ?string $saleId = null;

    #[OA\Property(property: 'refund_reason_code', type: 'string')]
    protected ?string $refundReasonCode = null;

    #[OA\Property(property: 'update_time', type: 'string')]
    protected string $updateTime;

    #[OA\Property(property: 'amount', ref: Amount::class)]
    protected Amount $amount;

    #[OA\Property(property: 'payment_mode', type: 'string')]
    protected string $paymentMode;

    #[OA\Property(property: 'create_time', type: 'string')]
    protected string $createTime;

    #[OA\Property(property: 'clearing_time', type: 'string')]
    protected string $clearingTime;

    #[OA\Property(property: 'protection_eligibility_type', type: 'string')]
    protected string $protectionEligibilityType;

    #[OA\Property(property: 'protection_eligibility', type: 'string')]
    protected string $protectionEligibility;

    #[OA\Property(property: 'transaction_fee', ref: Value::class)]
    protected Value $transactionFee;

    #[OA\Property(property: 'invoice_number', type: 'string')]
    protected string $invoiceNumber;

    #[OA\Property(property: 'links', type: 'array', items: new OA\Items(ref: Link::class))]
    protected ?LinkCollection $links = null;

    #[OA\Property(property: 'state', type: 'string')]
    protected string $state;

    #[OA\Property(property: 'merchant_id', type: 'string')]
    protected ?string $merchantId = null;

    public function getId(): string
    {
        return $this->id;
    }

    public function setId(string $id): void
    {
        $this->id = $id;
    }

    public function getParentPayment(): ?string
    {
        return $this->parentPayment;
    }

    public function setParentPayment(?string $parentPayment): void
    {
        $this->parentPayment = $parentPayment;
    }

    public function getBillingAgreementId(): ?string
    {
        return $this->billingAgreementId;
    }

    public function setBillingAgreementId(?string $billingAgreementId): void
    {
        $this->billingAgreementId = $billingAgreementId;
    }

    public function getSaleId(): ?string
    {
        return $this->saleId;
    }

    public function setSaleId(?string $saleId): void
    {
        $this->saleId = $saleId;
    }

    public function getRefundReasonCode(): ?string
    {
        return $this->refundReasonCode;
    }

    public function setRefundReasonCode(?string $refundReasonCode): void
    {
        $this->refundReasonCode = $refundReasonCode;
    }

    public function getUpdateTime(): string
    {
        return $this->updateTime;
    }

    public function setUpdateTime(string $updateTime): void
    {
        $this->updateTime = $updateTime;
    }

    public function getAmount(): Amount
    {
        return $this->amount;
    }

    public function setAmount(Amount $amount): void
    {
        $this->amount = $amount;
    }

    public function getPaymentMode(): string
    {
        return $this->paymentMode;
    }

    public function setPaymentMode(string $paymentMode): void
    {
        $this->paymentMode = $paymentMode;
    }

    public function getCreateTime(): string
    {
        return $this->createTime;
    }

    public function setCreateTime(string $createTime): void
    {
        $this->createTime = $createTime;
    }

    public function getClearingTime(): string
    {
        return $this->clearingTime;
    }

    public function setClearingTime(string $clearingTime): void
    {
        $this->clearingTime = $clearingTime;
    }

    public function getProtectionEligibilityType(): string
    {
        return $this->protectionEligibilityType;
    }

    public function setProtectionEligibilityType(string $protectionEligibilityType): void
    {
        $this->protectionEligibilityType = $protectionEligibilityType;
    }

    public function getProtectionEligibility(): string
    {
        return $this->protectionEligibility;
    }

    public function setProtectionEligibility(string $protectionEligibility): void
    {
        $this->protectionEligibility = $protectionEligibility;
    }

    public function getTransactionFee(): Value
    {
        return $this->transactionFee;
    }

    public function setTransactionFee(Value $transactionFee): void
    {
        $this->transactionFee = $transactionFee;
    }

    public function getInvoiceNumber(): string
    {
        return $this->invoiceNumber;
    }

    public function setInvoiceNumber(string $invoiceNumber): void
    {
        $this->invoiceNumber = $invoiceNumber;
    }

    public function getLinks(): LinkCollection
    {
        return $this->links ??= new LinkCollection();
    }

    public function setLinks(?LinkCollection $links): void
    {
        $this->links = $links;
    }

    public function getState(): string
    {
        return $this->state;
    }

    public function setState(string $state): void
    {
        $this->state = $state;
    }

    public function getMerchantId(): ?string
    {
        return $this->merchantId;
    }

    public function setMerchantId(?string $merchantId): void
    {
        $this->merchantId = $merchantId;
    }
}
