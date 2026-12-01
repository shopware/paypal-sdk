<?php declare(strict_types=1);
/*
 * (c) shopware AG <info@shopware.com>
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Shopware\PayPalSDK\Struct\V1\Shipping;

use OpenApi\Attributes as OA;
use Shopware\PayPalSDK\Struct\Struct;

#[OA\Schema(
    schema: 'paypal_v1_shipping_tracker',
    required: ['transaction_id', 'tracking_number', 'status', 'carrier', 'notify_buyer', 'shipment_date']
)]
class Tracker extends Struct
{
    public const string STATUS_SHIPPED = 'SHIPPED';
    public const string STATUS_CANCELLED = 'CANCELLED';

    #[OA\Property(property: 'transaction_id', type: 'string')]
    protected string $transactionId;

    #[OA\Property(property: 'tracking_number', type: 'string')]
    protected string $trackingNumber;

    #[OA\Property(property: 'status', type: 'string')]
    protected string $status;

    #[OA\Property(property: 'carrier', type: 'string')]
    protected string $carrier;

    #[OA\Property(property: 'notify_buyer', type: 'boolean')]
    protected bool $notifyBuyer;

    #[OA\Property(property: 'shipment_date', type: 'string', format: 'date-time')]
    protected string $shipmentDate;

    public function getTransactionId(): string
    {
        return $this->transactionId;
    }

    public function setTransactionId(string $transactionId): void
    {
        $this->transactionId = $transactionId;
    }

    public function getTrackingNumber(): string
    {
        return $this->trackingNumber;
    }

    public function setTrackingNumber(string $trackingNumber): void
    {
        $this->trackingNumber = $trackingNumber;
    }

    public function getStatus(): string
    {
        return $this->status;
    }

    public function setStatus(string $status): void
    {
        $this->status = $status;
    }

    public function getCarrier(): string
    {
        return $this->carrier;
    }

    public function setCarrier(string $carrier): void
    {
        $this->carrier = $carrier;
    }

    public function isNotifyBuyer(): bool
    {
        return $this->notifyBuyer;
    }

    public function setNotifyBuyer(bool $notifyBuyer): void
    {
        $this->notifyBuyer = $notifyBuyer;
    }

    public function getShipmentDate(): string
    {
        return $this->shipmentDate;
    }

    public function setShipmentDate(string $shipmentDate): void
    {
        $this->shipmentDate = $shipmentDate;
    }
}
