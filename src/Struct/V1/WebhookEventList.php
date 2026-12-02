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
use Shopware\PayPalSDK\Struct\V1\Webhook\Event;
use Shopware\PayPalSDK\Struct\V1\Webhook\EventCollection;

#[OA\Schema(schema: 'paypal_v1_webhook_event_list')]
class WebhookEventList extends Struct
{
    #[OA\Property(type: 'array', items: new OA\Items(ref: Event::class), nullable: true)]
    protected ?EventCollection $events = null;

    #[OA\Property(type: 'integer')]
    protected int $count = 0;

    #[OA\Property(type: 'array', items: new OA\Items(ref: Link::class), nullable: true)]
    protected ?LinkCollection $links = null;

    public function getEvents(): ?EventCollection
    {
        return $this->events;
    }

    public function setEvents(?EventCollection $events): void
    {
        $this->events = $events;
    }

    public function getCount(): int
    {
        return $this->count;
    }

    public function setCount(int $count): void
    {
        $this->count = $count;
    }

    public function getLinks(): ?LinkCollection
    {
        return $this->links;
    }

    public function setLinks(?LinkCollection $links): void
    {
        $this->links = $links;
    }
}
