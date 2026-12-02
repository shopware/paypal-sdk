<?php declare(strict_types=1);
/*
 * (c) shopware AG <info@shopware.com>
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Shopware\PayPalSDK\Tests\Unit\Gateway;

use GuzzleHttp\Psr7\Response;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;
use Shopware\PayPalSDK\Context\ApiContext;
use Shopware\PayPalSDK\Context\CredentialsOAuthContext;
use Shopware\PayPalSDK\Gateway\WebhookGateway;
use Shopware\PayPalSDK\Struct\V1\PatchCollection;
use Shopware\PayPalSDK\Struct\V1\Webhook;
use Shopware\PayPalSDK\Struct\V1\Webhook\SimulateEvent;
use Shopware\PayPalSDK\Test\Gateway\TestGateways;
use Shopware\PayPalSDK\Test\Request\TestClient;

/**
 * @internal
 */
#[CoversClass(WebhookGateway::class)]
class WebhookGatewayTest extends TestCase
{
    protected TestClient $client;

    protected TestGateways $gateways;

    protected function setUp(): void
    {
        $this->client = new TestClient();
        $this->gateways = new TestGateways($this->client);
    }

    public function testCreateWebhook(): void
    {
        $context = new ApiContext(new CredentialsOAuthContext('client-id', 'client-secret'), true, 'merchant-id');
        $body = (new Webhook())->assign(['id' => 'webhook-id']);

        $this->gateways->setCachedToken($context);
        $this->client->addResponse(new Response(body: \json_encode($body, \JSON_THROW_ON_ERROR)));

        $response = $this->gateways->webhookGateway()->createWebhook($body, $context);
        static::assertEquals($body, $response);

        $last = $this->client->getLast();
        static::assertNotNull($last);
        static::assertSame('POST', $last->getRequest()->getMethod());
        static::assertSame('/v1/notifications/webhooks', $last->getRequest()->getUri()->getPath());
        static::assertSame(\json_encode($body), (string) $last->getRequest()->getBody());
    }

    public function testGetWebhook(): void
    {
        $context = new ApiContext(new CredentialsOAuthContext('client-id', 'client-secret'), true, 'merchant-id');
        $body = (new Webhook())->assign(['id' => 'webhook-id']);

        $this->gateways->setCachedToken($context);
        $this->client->addResponse(new Response(body: \json_encode($body, \JSON_THROW_ON_ERROR)));

        $response = $this->gateways->webhookGateway()->getWebhook('webhookId', $context);

        $last = $this->client->getLast();
        static::assertNotNull($last);
        static::assertEquals($body, $response);
        static::assertSame('GET', $last->getRequest()->getMethod());
        static::assertSame('/v1/notifications/webhooks/webhookId', $last->getRequest()->getUri()->getPath());
    }

    public function testUpdateWebhook(): void
    {
        $context = new ApiContext(new CredentialsOAuthContext('client-id', 'client-secret'), true, 'merchant-id');
        $body = PatchCollection::createFromAssociative([[
            'op' => 'replace',
            'path' => '/some/path',
        ]]);

        $this->gateways->setCachedToken($context);
        $this->client->addResponse(new Response());

        $this->gateways->webhookGateway()->updateWebhook('webhookId', $body, $context);

        $last = $this->client->getLast();
        static::assertNotNull($last);
        static::assertSame('PATCH', $last->getRequest()->getMethod());
        static::assertSame('/v1/notifications/webhooks/webhookId', $last->getRequest()->getUri()->getPath());
        static::assertSame(\json_encode($body), (string) $last->getRequest()->getBody());
    }

    public function testDeleteWebhook(): void
    {
        $context = new ApiContext(new CredentialsOAuthContext('client-id', 'client-secret'), true, 'merchant-id');

        $this->gateways->setCachedToken($context);
        $this->client->addResponse(new Response());

        $this->gateways->webhookGateway()->deleteWebhook('webhookId', $context);

        $last = $this->client->getLast();
        static::assertNotNull($last);
        static::assertSame('DELETE', $last->getRequest()->getMethod());
        static::assertSame('/v1/notifications/webhooks/webhookId', $last->getRequest()->getUri()->getPath());
    }

    public function testGetWebhookEvents(): void
    {
        $context = new ApiContext(new CredentialsOAuthContext('client-id', 'client-secret'), true, 'merchant-id');

        $this->gateways->setCachedToken($context);
        $this->client->addResponse(new Response(body: \json_encode([
            'events' => [['id' => 'event-id', 'event_type' => 'PAYMENT.CAPTURE.COMPLETED']],
            'count' => 1,
            'links' => [],
        ], \JSON_THROW_ON_ERROR)));

        $response = $this->gateways->webhookGateway()->getWebhookEvents(
            $context,
            new \DateTimeImmutable('2026-12-01 12:30:00', new \DateTimeZone('Europe/Berlin')),
            new \DateTimeImmutable('2026-12-02 00:00:00', new \DateTimeZone('UTC')),
            25,
        );

        $events = $response->getEvents();
        static::assertNotNull($events);
        static::assertCount(1, $events);
        static::assertSame('event-id', $events->first()?->getId());
        static::assertSame(1, $response->getCount());

        $last = $this->client->getLast();
        static::assertNotNull($last);
        static::assertSame('GET', $last->getRequest()->getMethod());
        static::assertSame('/v1/notifications/webhooks-events', $last->getRequest()->getUri()->getPath());
        static::assertSame(
            'page_size=25&start_time=2026-12-01T11%3A30%3A00Z&end_time=2026-12-02T00%3A00%3A00Z',
            $last->getRequest()->getUri()->getQuery()
        );
    }

    public function testGetWebhookEventsWithoutFilters(): void
    {
        $context = new ApiContext(new CredentialsOAuthContext('client-id', 'client-secret'), true, 'merchant-id');

        $this->gateways->setCachedToken($context);
        $this->client->addResponse(new Response(body: '{"count":0}'));

        $response = $this->gateways->webhookGateway()->getWebhookEvents($context);

        static::assertNull($response->getEvents());
        static::assertNull($response->getLinks());

        $last = $this->client->getLast();
        static::assertNotNull($last);
        static::assertSame('', $last->getRequest()->getUri()->getQuery());
    }

    public function testSimulateEvent(): void
    {
        $context = new ApiContext(new CredentialsOAuthContext('client-id', 'client-secret'), true, 'merchant-id');
        $body = (new SimulateEvent())->assign([
            'webhook_id' => 'webhook-id',
            'event_type' => 'PAYMENT.CAPTURE.COMPLETED',
            'resource_version' => '2.0',
        ]);

        $this->gateways->setCachedToken($context);
        $this->client->addResponse(new Response(body: '{"id":"event-id","event_type":"PAYMENT.CAPTURE.COMPLETED"}'));

        $response = $this->gateways->webhookGateway()->simulateEvent($body, $context);

        static::assertSame('event-id', $response->getId());
        static::assertSame('PAYMENT.CAPTURE.COMPLETED', $response->getEventType());

        $last = $this->client->getLast();
        static::assertNotNull($last);
        static::assertSame('POST', $last->getRequest()->getMethod());
        static::assertSame('/v1/notifications/simulate-event', $last->getRequest()->getUri()->getPath());
        static::assertSame(
            '{"webhook_id":"webhook-id","event_type":"PAYMENT.CAPTURE.COMPLETED","resource_version":"2.0"}',
            (string) $last->getRequest()->getBody()
        );
    }
}
