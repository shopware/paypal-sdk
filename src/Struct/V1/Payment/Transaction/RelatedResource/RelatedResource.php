<?php declare(strict_types=1);
/*
 * (c) shopware AG <info@shopware.com>
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Shopware\PayPalSDK\Struct\V1\Payment\Transaction\RelatedResource;

use OpenApi\Attributes as OA;
use Shopware\PayPalSDK\Struct\Struct;
use Shopware\PayPalSDK\Struct\V1\Common\Amount;
use Shopware\PayPalSDK\Struct\V1\Common\Link;
use Shopware\PayPalSDK\Struct\V1\Common\LinkCollection;

abstract class RelatedResource extends Struct
{
    #[OA\Property(property: 'id', type: 'string')]
    protected string $id;

    #[OA\Property(property: 'state', type: 'string')]
    protected string $state;

    #[OA\Property(property: 'amount', ref: Amount::class)]
    protected Amount $amount;

    #[OA\Property(property: 'payment_mode', type: 'string')]
    protected ?string $paymentMode = null;

    #[OA\Property(property: 'create_time', type: 'string')]
    protected string $createTime;

    #[OA\Property(property: 'update_time', type: 'string')]
    protected ?string $updateTime = null;

    #[OA\Property(property: 'protection_eligibility', type: 'string')]
    protected ?string $protectionEligibility = null;

    #[OA\Property(property: 'protection_eligibility_type', type: 'string')]
    protected ?string $protectionEligibilityType = null;

    #[OA\Property(property: 'receipt_id', type: 'string')]
    protected ?string $receiptId = null;

    #[OA\Property(property: 'parent_payment', type: 'string')]
    protected ?string $parentPayment = null;

    #[OA\Property(property: 'links', type: 'array', items: new OA\Items(ref: Link::class))]
    protected ?LinkCollection $links = null;

    public function getId(): string
    {
        return $this->id;
    }

    public function setId(string $id): void
    {
        $this->id = $id;
    }

    public function getState(): string
    {
        return $this->state;
    }

    public function setState(string $state): void
    {
        $this->state = \mb_strtolower($state);
    }

    public function getAmount(): Amount
    {
        return $this->amount;
    }

    public function setAmount(Amount $amount): void
    {
        $this->amount = $amount;
    }

    public function getPaymentMode(): ?string
    {
        return $this->paymentMode;
    }

    public function setPaymentMode(?string $paymentMode): void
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

    public function getUpdateTime(): ?string
    {
        return $this->updateTime;
    }

    public function setUpdateTime(?string $updateTime): void
    {
        $this->updateTime = $updateTime;
    }

    public function getProtectionEligibility(): ?string
    {
        return $this->protectionEligibility;
    }

    public function setProtectionEligibility(?string $protectionEligibility): void
    {
        $this->protectionEligibility = $protectionEligibility;
    }

    public function getProtectionEligibilityType(): ?string
    {
        return $this->protectionEligibilityType;
    }

    public function setProtectionEligibilityType(?string $protectionEligibilityType): void
    {
        $this->protectionEligibilityType = $protectionEligibilityType;
    }

    public function getReceiptId(): ?string
    {
        return $this->receiptId;
    }

    public function setReceiptId(?string $receiptId): void
    {
        $this->receiptId = $receiptId;
    }

    public function getParentPayment(): ?string
    {
        return $this->parentPayment;
    }

    public function setParentPayment(?string $parentPayment): void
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
