<?php declare(strict_types=1);
/*
 * (c) shopware AG <info@shopware.com>
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Shopware\PayPalSDK\Struct\V1\Webhook;

use OpenApi\Attributes as OA;
use Shopware\PayPalSDK\Struct\Pattern;
use Shopware\PayPalSDK\Struct\Struct;

/**
 * PayPal requires either the webhook ID or the URL.
 */
#[OA\Schema(schema: 'paypal_v1_webhook_simulate_event', required: ['event_type'])]
class SimulateEvent extends Struct
{
    #[OA\Property(property: 'webhook_id', type: 'string', maxLength: 50, pattern: Pattern::WEBHOOK_ID)]
    protected ?string $webhookId = null;

    #[OA\Property(property: 'url', type: 'string', format: 'uri', maxLength: 2048)]
    protected ?string $url = null;

    #[OA\Property(property: 'event_type', type: 'string', maxLength: 50, pattern: Pattern::EVENT_TYPE)]
    protected string $eventType;

    #[OA\Property(property: 'resource_version', type: 'string')]
    protected ?string $resourceVersion = null;

    public function getWebhookId(): ?string
    {
        return $this->webhookId;
    }

    public function setWebhookId(?string $webhookId): void
    {
        $this->webhookId = $webhookId;
    }

    public function getUrl(): ?string
    {
        return $this->url;
    }

    public function setUrl(?string $url): void
    {
        $this->url = $url;
    }

    public function getEventType(): string
    {
        return $this->eventType;
    }

    public function setEventType(string $eventType): void
    {
        $this->eventType = $eventType;
    }

    public function getResourceVersion(): ?string
    {
        return $this->resourceVersion;
    }

    public function setResourceVersion(?string $resourceVersion): void
    {
        $this->resourceVersion = $resourceVersion;
    }
}
