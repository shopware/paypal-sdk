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
use Shopware\PayPalSDK\Struct\V1\Disputes\Item;
use Shopware\PayPalSDK\Struct\V1\Disputes\ItemCollection;

#[OA\Schema(schema: 'paypal_v1_disputes')]
class Disputes extends Struct
{
    #[OA\Property(property: 'items', type: 'array', items: new OA\Items(ref: Item::class), minItems: 1, maxItems: 100)]
    protected ?ItemCollection $items = null;

    #[OA\Property(property: 'links', type: 'array', items: new OA\Items(ref: Link::class), minItems: 1, maxItems: 10)]
    protected ?LinkCollection $links = null;

    public function getItems(): ItemCollection
    {
        return $this->items ??= new ItemCollection();
    }

    public function setItems(?ItemCollection $items): void
    {
        $this->items = $items;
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
