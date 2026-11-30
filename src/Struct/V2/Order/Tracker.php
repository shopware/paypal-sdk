<?php declare(strict_types=1);
/*
 * (c) shopware AG <info@shopware.com>
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Shopware\PayPalSDK\Struct\V2\Order;

use OpenApi\Attributes as OA;
use Shopware\PayPalSDK\Struct\Pattern;
use Shopware\PayPalSDK\Struct\Struct;
use Shopware\PayPalSDK\Struct\V2\Order\PurchaseUnit\Shipping\Tracker\Item;
use Shopware\PayPalSDK\Struct\V2\Order\PurchaseUnit\Shipping\Tracker\ItemCollection;

#[OA\Schema(schema: 'paypal_v2_order_tracker', required: ['capture_id', 'tracking_number', 'carrier'])]
class Tracker extends Struct
{
    public const int MAX_LENGTH_TRACKING_NUMBER = 64;
    public const string CARRIER_OTHER = 'OTHER';

    #[OA\Property(property: 'capture_id', type: 'string', minLength: 1, maxLength: 50, pattern: Pattern::ALNUM_OR_EMPTY)]
    protected string $captureId;

    #[OA\Property(property: 'tracking_number', type: 'string', maxLength: self::MAX_LENGTH_TRACKING_NUMBER, minLength: 1)]
    protected string $trackingNumber;

    #[OA\Property(property: 'carrier', type: 'string')]
    protected string $carrier;

    #[OA\Property(property: 'carrier_name_other', type: 'string', minLength: 1, maxLength: 64)]
    protected ?string $carrierNameOther = null;

    #[OA\Property(property: 'notify_payer', type: 'boolean')]
    protected ?bool $notifyPayer = null;

    #[OA\Property(property: 'items', type: 'array', items: new OA\Items(ref: Item::class))]
    protected ?ItemCollection $items = null;

    public function getCaptureId(): string
    {
        return $this->captureId;
    }

    public function setCaptureId(string $captureId): void
    {
        $this->captureId = $captureId;
    }

    public function getTrackingNumber(): string
    {
        return $this->trackingNumber;
    }

    /**
     * @throws \LengthException if given parameter is too long
     */
    public function setTrackingNumber(string $trackingNumber): void
    {
        if (\mb_strlen($trackingNumber) > self::MAX_LENGTH_TRACKING_NUMBER) {
            throw new \LengthException(
                \sprintf(
                    '%s::$trackingNumber must not be longer than %s characters',
                    self::class,
                    self::MAX_LENGTH_TRACKING_NUMBER
                )
            );
        }

        $this->trackingNumber = $trackingNumber;
    }

    public function getCarrier(): string
    {
        return $this->carrier;
    }

    public function setCarrier(string $carrier): void
    {
        $this->carrier = $carrier;
    }

    public function getCarrierNameOther(): ?string
    {
        return $this->carrierNameOther;
    }

    public function setCarrierNameOther(?string $carrierNameOther): void
    {
        $this->carrierNameOther = $carrierNameOther;
    }

    public function isNotifyPayer(): ?bool
    {
        return $this->notifyPayer;
    }

    public function setNotifyPayer(?bool $notifyPayer): void
    {
        $this->notifyPayer = $notifyPayer;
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
