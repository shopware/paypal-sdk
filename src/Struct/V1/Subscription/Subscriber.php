<?php declare(strict_types=1);
/*
 * (c) shopware AG <info@shopware.com>
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Shopware\PayPalSDK\Struct\V1\Subscription;

use OpenApi\Attributes as OA;
use Shopware\PayPalSDK\Struct\Struct;
use Shopware\PayPalSDK\Struct\V1\Subscription\Subscriber\Name;
use Shopware\PayPalSDK\Struct\V1\Subscription\Subscriber\ShippingAddress;

/**
 * @experimental
 */
#[OA\Schema(schema: 'paypal_v1_subscription_subscriber', required: ['name', 'email_address', 'payer_id'])]
class Subscriber extends Struct
{
    #[OA\Property(property: 'name', ref: Name::class)]
    protected Name $name;

    #[OA\Property(property: 'email_address', type: 'string')]
    protected string $emailAddress;

    #[OA\Property(property: 'payer_id', type: 'string')]
    protected string $payerId;

    #[OA\Property(property: 'shipping_address', ref: ShippingAddress::class)]
    protected ?ShippingAddress $shippingAddress = null;

    public function getName(): Name
    {
        return $this->name;
    }

    public function setName(Name $name): void
    {
        $this->name = $name;
    }

    public function getEmailAddress(): string
    {
        return $this->emailAddress;
    }

    public function setEmailAddress(string $emailAddress): void
    {
        $this->emailAddress = $emailAddress;
    }

    public function getPayerId(): string
    {
        return $this->payerId;
    }

    public function setPayerId(string $payerId): void
    {
        $this->payerId = $payerId;
    }

    public function getShippingAddress(): ?ShippingAddress
    {
        return $this->shippingAddress;
    }

    public function setShippingAddress(?ShippingAddress $shippingAddress): void
    {
        $this->shippingAddress = $shippingAddress;
    }
}
