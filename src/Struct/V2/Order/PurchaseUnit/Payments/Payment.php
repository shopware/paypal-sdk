<?php declare(strict_types=1);
/*
 * (c) shopware AG <info@shopware.com>
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Shopware\PayPalSDK\Struct\V2\Order\PurchaseUnit\Payments;

use OpenApi\Attributes as OA;
use Shopware\PayPalSDK\Struct\Pattern;
use Shopware\PayPalSDK\Struct\Struct;
use Shopware\PayPalSDK\Struct\V2\Common\Link;
use Shopware\PayPalSDK\Struct\V2\Common\LinkCollection;
use Shopware\PayPalSDK\Struct\V2\Common\Money;
use Shopware\PayPalSDK\Struct\V2\Order\PurchaseUnit\Payments\Common\PaymentSupplementaryData;

abstract class Payment extends Struct
{
    public const int MAX_LENGTH_INVOICE_ID = 127;
    public const int MAX_LENGTH_NOTE_TO_PAYER = 255;

    #[OA\Property(property: 'status', readOnly: true, type: 'string')]
    protected string $status;

    #[OA\Property(property: 'id', readOnly: true, type: 'string')]
    protected string $id;

    #[OA\Property(property: 'amount', ref: Money::class)]
    protected ?Money $amount = null;

    #[OA\Property(property: 'custom_id', type: 'string', minLength: 1, maxLength: 127)]
    protected ?string $customId = null;

    #[OA\Property(property: 'links', type: 'array', items: new OA\Items(ref: Link::class))]
    protected ?LinkCollection $links = null;

    #[OA\Property(property: 'create_time', type: 'string', minLength: 20, maxLength: 64, pattern: Pattern::DATE_TIME)]
    protected ?string $createTime = null;

    #[OA\Property(property: 'update_time', type: 'string', minLength: 20, maxLength: 64, pattern: Pattern::DATE_TIME)]
    protected ?string $updateTime = null;

    #[OA\Property(property: 'supplementary_data', ref: PaymentSupplementaryData::class)]
    protected ?PaymentSupplementaryData $supplementaryData = null;

    public function getStatus(): string
    {
        return $this->status;
    }

    public function setStatus(string $status): void
    {
        $this->status = $status;
    }

    public function getId(): string
    {
        return $this->id;
    }

    public function setId(string $id): void
    {
        $this->id = $id;
    }

    public function getAmount(): ?Money
    {
        return $this->amount;
    }

    public function setAmount(?Money $amount): void
    {
        $this->amount = $amount;
    }

    public function getCustomId(): ?string
    {
        return $this->customId;
    }

    public function setCustomId(?string $customId): void
    {
        $this->customId = $customId;
    }

    public function getLinks(): LinkCollection
    {
        return $this->links ??= new LinkCollection();
    }

    public function setLinks(?LinkCollection $links): void
    {
        $this->links = $links;
    }

    public function getCreateTime(): ?string
    {
        return $this->createTime;
    }

    public function setCreateTime(?string $createTime): void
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

    public function getSupplementaryData(): ?PaymentSupplementaryData
    {
        return $this->supplementaryData;
    }

    public function setSupplementaryData(?PaymentSupplementaryData $supplementaryData): void
    {
        $this->supplementaryData = $supplementaryData;
    }
}
