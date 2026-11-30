<?php declare(strict_types=1);
/*
 * (c) shopware AG <info@shopware.com>
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Shopware\PayPalSDK\Struct\V1\Webhook\Events;

use OpenApi\Attributes as OA;
use Shopware\PayPalSDK\Struct\Struct;
use Shopware\PayPalSDK\Struct\V2\Order\PaymentSource;
use Shopware\PayPalSDK\Struct\V2\Order\PurchaseUnit;
use Shopware\PayPalSDK\Struct\V2\Order\PurchaseUnitCollection;

/**
 * Resource shape for {@see \Shopware\PayPalSDK\Struct\V1\Webhook\WebhookEventTypes::CHECKOUT_PAYMENT_APPROVAL_REVERSED}.
 *
 * The resource is a projection of an order rather than a REST API object, so PayPal sends
 * `order_id` instead of `id` and omits both `resource_type` and `resource_version`. It is
 * therefore resolved by event type in {@see \Shopware\PayPalSDK\Struct\V1\Webhook\Event::identifyResource()}.
 */
#[OA\Schema(schema: 'paypal_v1_webhook_events_payment_approval_reversed', required: ['order_id'])]
class PaymentApprovalReversed extends Struct
{
    #[OA\Property(property: 'order_id', type: 'string')]
    protected string $orderId;

    #[OA\Property(property: 'purchase_units', type: 'array', items: new OA\Items(ref: PurchaseUnit::class))]
    protected ?PurchaseUnitCollection $purchaseUnits = null;

    #[OA\Property(property: 'payment_source', ref: PaymentSource::class)]
    protected ?PaymentSource $paymentSource = null;

    public function getOrderId(): string
    {
        return $this->orderId;
    }

    public function setOrderId(string $orderId): void
    {
        $this->orderId = $orderId;
    }

    public function getPurchaseUnits(): PurchaseUnitCollection
    {
        return $this->purchaseUnits ??= new PurchaseUnitCollection();
    }

    public function setPurchaseUnits(?PurchaseUnitCollection $purchaseUnits): void
    {
        $this->purchaseUnits = $purchaseUnits;
    }

    public function getPaymentSource(): ?PaymentSource
    {
        return $this->paymentSource;
    }

    public function setPaymentSource(?PaymentSource $paymentSource): void
    {
        $this->paymentSource = $paymentSource;
    }
}
