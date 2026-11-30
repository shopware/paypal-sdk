<?php declare(strict_types=1);
/*
 * (c) shopware AG <info@shopware.com>
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Shopware\PayPalSDK\Struct\V1\Payment\Transaction;

use OpenApi\Attributes as OA;
use Shopware\PayPalSDK\Struct\Struct;
use Shopware\PayPalSDK\Struct\V1\Payment\Transaction\ItemList\Item;
use Shopware\PayPalSDK\Struct\V1\Payment\Transaction\ItemList\ItemCollection;
use Shopware\PayPalSDK\Struct\V1\Payment\Transaction\ItemList\ShippingAddress;
use Shopware\PayPalSDK\Struct\V1\Payment\Transaction\ItemList\ShippingOption;
use Shopware\PayPalSDK\Struct\V1\Payment\Transaction\ItemList\ShippingOptionCollection;

#[OA\Schema(schema: 'paypal_v1_payment_transaction_item_list', required: ['shipping_address'])]
class ItemList extends Struct
{
    #[OA\Property(property: 'shipping_address', ref: ShippingAddress::class)]
    protected ShippingAddress $shippingAddress;

    #[OA\Property(property: 'items', type: 'array', items: new OA\Items(ref: Item::class))]
    protected ?ItemCollection $items = null;

    #[OA\Property(property: 'shipping_options', type: 'array', items: new OA\Items(ref: ShippingOption::class))]
    protected ?ShippingOptionCollection $shippingOptions = null;

    #[OA\Property(property: 'shipping_phone_number', type: 'string')]
    protected ?string $shippingPhoneNumber = null;

    public function getShippingAddress(): ShippingAddress
    {
        return $this->shippingAddress;
    }

    public function setShippingAddress(ShippingAddress $shippingAddress): void
    {
        $this->shippingAddress = $shippingAddress;
    }

    public function getItems(): ItemCollection
    {
        return $this->items ??= new ItemCollection();
    }

    public function setItems(?ItemCollection $items): void
    {
        $this->items = $items;
    }

    public function getShippingOptions(): ShippingOptionCollection
    {
        return $this->shippingOptions ??= new ShippingOptionCollection();
    }

    public function setShippingOptions(?ShippingOptionCollection $shippingOptions): void
    {
        $this->shippingOptions = $shippingOptions;
    }

    public function getShippingPhoneNumber(): ?string
    {
        return $this->shippingPhoneNumber;
    }

    public function setShippingPhoneNumber(?string $shippingPhoneNumber): void
    {
        $this->shippingPhoneNumber = $shippingPhoneNumber;
    }
}
