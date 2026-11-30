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
use Shopware\PayPalSDK\Struct\V2\Common\Address;
use Shopware\PayPalSDK\Struct\V2\Common\Name;
use Shopware\PayPalSDK\Struct\V2\Order\PaymentSource\Common\Phone;

#[OA\Schema(schema: 'paypal_v2_order_payer', required: ['name', 'email_address'])]
class Payer extends Struct
{
    #[OA\Property(property: 'name', ref: Name::class)]
    protected Name $name;

    #[OA\Property(property: 'email_address', type: 'string', minLength: 3, maxLength: 254, pattern: Pattern::CONTAINS_EMAIL_ADDRESS)]
    protected string $emailAddress;

    #[OA\Property(property: 'payer_id', type: 'string', minLength: 13, maxLength: 13, pattern: Pattern::ACCOUNT_ID)]
    protected ?string $payerId = null;

    #[OA\Property(property: 'phone', ref: Phone::class)]
    protected ?Phone $phone = null;

    #[OA\Property(property: 'address', ref: Address::class)]
    protected ?Address $address = null;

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

    public function getPayerId(): ?string
    {
        return $this->payerId;
    }

    public function setPayerId(?string $payerId): void
    {
        $this->payerId = $payerId;
    }

    public function getPhone(): ?Phone
    {
        return $this->phone;
    }

    public function setPhone(?Phone $phone): void
    {
        $this->phone = $phone;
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
