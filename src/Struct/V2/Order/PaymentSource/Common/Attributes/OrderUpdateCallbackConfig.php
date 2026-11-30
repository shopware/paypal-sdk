<?php declare(strict_types=1);
/*
 * (c) shopware AG <info@shopware.com>
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Shopware\PayPalSDK\Struct\V2\Order\PaymentSource\Common\Attributes;

use OpenApi\Attributes as OA;
use Shopware\PayPalSDK\Struct\Struct;

#[OA\Schema(
    schema: 'paypal_v2_order_payment_source_common_attributes_order_update_callback_config',
    required: ['callback_url', 'callback_events']
)]
class OrderUpdateCallbackConfig extends Struct
{
    public const string CALLBACK_EVENT_SHIPPING_ADDRESS = 'SHIPPING_ADDRESS';
    public const string CALLBACK_EVENT_SHIPPING_OPTIONS = 'SHIPPING_OPTIONS';

    #[OA\Property(property: 'callback_url', type: 'string', format: 'uri', minLength: 10, maxLength: 2040)]
    protected string $callbackUrl;

    /** @var string[] */
    #[OA\Property(property: 'callback_events', type: 'array', items: new OA\Items(type: 'string', enum: [self::CALLBACK_EVENT_SHIPPING_ADDRESS, self::CALLBACK_EVENT_SHIPPING_OPTIONS]), minItems: 1, maxItems: 5)]
    protected array $callbackEvents;

    public function getCallbackUrl(): string
    {
        return $this->callbackUrl;
    }

    public function setCallbackUrl(string $callbackUrl): void
    {
        $this->callbackUrl = $callbackUrl;
    }

    /**
     * @return string[]
     */
    public function getCallbackEvents(): array
    {
        return $this->callbackEvents;
    }

    /**
     * @param string[] $callbackEvents
     */
    public function setCallbackEvents(array $callbackEvents): void
    {
        $this->callbackEvents = $callbackEvents;
    }
}
