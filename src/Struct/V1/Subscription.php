<?php declare(strict_types=1);
/*
 * (c) shopware AG <info@shopware.com>
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Shopware\PayPalSDK\Struct\V1;

use OpenApi\Attributes as OA;
use Shopware\PayPalSDK\Struct\Struct;
use Shopware\PayPalSDK\Struct\V1\Common\Link;
use Shopware\PayPalSDK\Struct\V1\Common\LinkCollection;
use Shopware\PayPalSDK\Struct\V1\Common\Money;
use Shopware\PayPalSDK\Struct\V1\Subscription\ApplicationContext;
use Shopware\PayPalSDK\Struct\V1\Subscription\BillingInfo;
use Shopware\PayPalSDK\Struct\V1\Subscription\Subscriber;

/**
 * @experimental
 */
#[OA\Schema(
    schema: 'paypal_v1_subscription',
    required: [
        'id',
        'plan_id',
        'start_time',
        'quantity',
        'shipping_amount',
        'subscriber',
        'application_context',
        'status',
        'status_update_time',
        'create_time',
        'update_time',
    ]
)]
class Subscription extends Struct
{
    #[OA\Property(property: 'id', type: 'string')]
    protected string $id;

    #[OA\Property(property: 'plan_id', type: 'string')]
    protected string $planId;

    #[OA\Property(property: 'start_time', type: 'string')]
    protected string $startTime;

    #[OA\Property(property: 'quantity', type: 'string')]
    protected string $quantity;

    #[OA\Property(property: 'shipping_amount', ref: Money::class)]
    protected Money $shippingAmount;

    #[OA\Property(property: 'subscriber', ref: Subscriber::class)]
    protected Subscriber $subscriber;

    #[OA\Property(property: 'billing_info', ref: BillingInfo::class)]
    protected ?BillingInfo $billingInfo = null;

    #[OA\Property(property: 'application_context', ref: ApplicationContext::class)]
    protected ApplicationContext $applicationContext;

    #[OA\Property(property: 'status', type: 'string')]
    protected string $status;

    #[OA\Property(property: 'status_update_time', type: 'string')]
    protected string $statusUpdateTime;

    #[OA\Property(property: 'create_time', type: 'string')]
    protected string $createTime;

    #[OA\Property(property: 'update_time', type: 'string')]
    protected string $updateTime;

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

    public function getPlanId(): string
    {
        return $this->planId;
    }

    public function setPlanId(string $planId): void
    {
        $this->planId = $planId;
    }

    public function getStartTime(): string
    {
        return $this->startTime;
    }

    public function setStartTime(string $startTime): void
    {
        $this->startTime = $startTime;
    }

    public function getQuantity(): string
    {
        return $this->quantity;
    }

    public function setQuantity(string $quantity): void
    {
        $this->quantity = $quantity;
    }

    public function getShippingAmount(): Money
    {
        return $this->shippingAmount;
    }

    public function setShippingAmount(Money $shippingAmount): void
    {
        $this->shippingAmount = $shippingAmount;
    }

    public function getSubscriber(): Subscriber
    {
        return $this->subscriber;
    }

    public function setSubscriber(Subscriber $subscriber): void
    {
        $this->subscriber = $subscriber;
    }

    public function getBillingInfo(): ?BillingInfo
    {
        return $this->billingInfo;
    }

    public function setBillingInfo(?BillingInfo $billingInfo): void
    {
        $this->billingInfo = $billingInfo;
    }

    public function getApplicationContext(): ApplicationContext
    {
        return $this->applicationContext;
    }

    public function setApplicationContext(ApplicationContext $applicationContext): void
    {
        $this->applicationContext = $applicationContext;
    }

    public function getStatus(): string
    {
        return $this->status;
    }

    public function setStatus(string $status): void
    {
        $this->status = $status;
    }

    public function getStatusUpdateTime(): string
    {
        return $this->statusUpdateTime;
    }

    public function setStatusUpdateTime(string $statusUpdateTime): void
    {
        $this->statusUpdateTime = $statusUpdateTime;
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
