<?php declare(strict_types=1);
/*
 * (c) shopware AG <info@shopware.com>
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Shopware\PayPalSDK\Struct\V1\Subscription\Subscriber;

use OpenApi\Attributes as OA;
use Shopware\PayPalSDK\Struct\Struct;
use Shopware\PayPalSDK\Struct\V1\Subscription\Subscriber\ShippingAddress\Address;
use Shopware\PayPalSDK\Struct\V1\Subscription\Subscriber\ShippingAddress\Name;

/**
 * @experimental
 */
#[OA\Schema(schema: 'paypal_v1_subscription_subscriber_shipping_address')]
class ShippingAddress extends Struct
{
    #[OA\Property(property: 'name', ref: Name::class)]
    protected ?Name $name = null;

    #[OA\Property(property: 'address', ref: Address::class)]
    protected ?Address $address = null;

    public function getName(): ?Name
    {
        return $this->name;
    }

    public function setName(?Name $name): void
    {
        $this->name = $name;
    }

    public function getAddress(): ?Address
    {
        return $this->address;
    }

    public function setAddress(?Address $address): void
    {
        $this->address = $address;
    }
}
