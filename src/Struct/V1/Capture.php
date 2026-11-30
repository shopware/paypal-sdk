<?php declare(strict_types=1);
/*
 * (c) shopware AG <info@shopware.com>
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Shopware\PayPalSDK\Struct\V1;

use OpenApi\Attributes as OA;
use Shopware\PayPalSDK\Struct\Struct;
use Shopware\PayPalSDK\Struct\V1\Capture\TransactionFee;
use Shopware\PayPalSDK\Struct\V1\Common\Amount;
use Shopware\PayPalSDK\Struct\V1\Common\Link;
use Shopware\PayPalSDK\Struct\V1\Common\LinkCollection;

#[OA\Schema(
    schema: 'paypal_v1_capture',
    required: ['amount', 'is_final_capture', 'id', 'state', 'transaction_fee', 'create_time', 'update_time']
)]
class Capture extends Struct
{
    #[OA\Property(property: 'amount', ref: Amount::class)]
    protected Amount $amount;

    #[OA\Property(property: 'is_final_capture', type: 'boolean')]
    protected bool $isFinalCapture;

    #[OA\Property(property: 'id', type: 'string')]
    protected string $id;

    #[OA\Property(property: 'state', type: 'string')]
    protected string $state;

    #[OA\Property(property: 'reason_code', type: 'string')]
    protected ?string $reasonCode = null;

    #[OA\Property(property: 'parent_payment', type: 'string')]
    protected ?string $parentPayment = null;

    #[OA\Property(property: 'transaction_fee', ref: TransactionFee::class)]
    protected TransactionFee $transactionFee;

    #[OA\Property(property: 'create_time', type: 'string')]
    protected string $createTime;

    #[OA\Property(property: 'update_time', type: 'string')]
    protected string $updateTime;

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

    public function isFinalCapture(): bool
    {
        return $this->isFinalCapture;
    }

    public function setIsFinalCapture(bool $isFinalCapture): void
    {
        $this->isFinalCapture = $isFinalCapture;
    }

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
        $this->state = $state;
    }

    public function getReasonCode(): ?string
    {
        return $this->reasonCode;
    }

    public function setReasonCode(?string $reasonCode): void
    {
        $this->reasonCode = $reasonCode;
    }

    public function getParentPayment(): ?string
    {
        return $this->parentPayment;
    }

    public function setParentPayment(?string $parentPayment): void
    {
        $this->parentPayment = $parentPayment;
    }

    public function getTransactionFee(): TransactionFee
    {
        return $this->transactionFee;
    }

    public function setTransactionFee(TransactionFee $transactionFee): void
    {
        $this->transactionFee = $transactionFee;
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

    public function getLinks(): LinkCollection
    {
        return $this->links ??= new LinkCollection();
    }

    public function setLinks(?LinkCollection $links): void
    {
        $this->links = $links;
    }
}
