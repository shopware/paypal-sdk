<?php declare(strict_types=1);
/*
 * (c) shopware AG <info@shopware.com>
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Shopware\PayPalSDK\Gateway;

use Shopware\PayPalSDK\Contract\Context\ApiContextInterface;
use Shopware\PayPalSDK\Struct\V1\PatchCollection;
use Shopware\PayPalSDK\Struct\V1\Webhook;
use Shopware\PayPalSDK\Struct\V1\Webhook\Event;
use Shopware\PayPalSDK\Struct\V1\Webhook\SimulateEvent;
use Shopware\PayPalSDK\Struct\V1\WebhookEventList;
use Shopware\PayPalSDK\Struct\V1\WebhookList;

class WebhookGateway extends AbstractGateway
{
    public const string GATEWAY_URL = '/v1/notifications/webhooks';
    public const string EVENTS_URL = '/v1/notifications/webhooks-events';
    public const string SIMULATE_EVENT_URL = '/v1/notifications/simulate-event';

    private const string TIME_FORMAT = 'Y-m-d\\TH:i:s\\Z';

    public function createWebhook(Webhook $webhook, ApiContextInterface $context): Webhook
    {
        return $this->request(
            'POST',
            self::GATEWAY_URL,
            $webhook,
            Webhook::class,
            $context
        );
    }

    public function getWebhook(string $webhookId, ApiContextInterface $context): Webhook
    {
        return $this->request(
            'GET',
            self::GATEWAY_URL . '/' . $webhookId,
            null,
            Webhook::class,
            $context
        );
    }

    public function getWebhookList(ApiContextInterface $context): WebhookList
    {
        return $this->request(
            'GET',
            self::GATEWAY_URL,
            null,
            WebhookList::class,
            $context
        );
    }

    public function updateWebhook(string $webhookId, PatchCollection $patches, ApiContextInterface $context): void
    {
        $this->request(
            'PATCH',
            self::GATEWAY_URL . '/' . $webhookId,
            $patches,
            null,
            $context
        );
    }

    public function deleteWebhook(string $webhookId, ApiContextInterface $context): void
    {
        $this->request(
            'DELETE',
            self::GATEWAY_URL . '/' . $webhookId,
            null,
            null,
            $context
        );
    }

    /**
     * Newest events first.
     */
    public function getWebhookEvents(ApiContextInterface $context, ?\DateTimeInterface $startTime = null, ?\DateTimeInterface $endTime = null, ?int $pageSize = null): WebhookEventList
    {
        return $this->request(
            'GET',
            self::EVENTS_URL,
            null,
            WebhookEventList::class,
            $context
                ->withQueryParameter('page_size', $pageSize === null ? null : (string) $pageSize)
                ->withQueryParameter('start_time', self::formatTime($startTime))
                ->withQueryParameter('end_time', self::formatTime($endTime)),
        );
    }

    public function simulateEvent(SimulateEvent $event, ApiContextInterface $context): Event
    {
        return $this->request(
            'POST',
            self::SIMULATE_EVENT_URL,
            $event,
            Event::class,
            $context
        );
    }

    private static function formatTime(?\DateTimeInterface $time): ?string
    {
        return $time === null ? null : \DateTimeImmutable::createFromInterface($time)->setTimezone(new \DateTimeZone('UTC'))->format(self::TIME_FORMAT);
    }
}
