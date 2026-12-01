<?php declare(strict_types=1);
/*
 * (c) shopware AG <info@shopware.com>
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Shopware\PayPalSDK\Struct\V2\Order\PaymentSource;

use OpenApi\Attributes as OA;
use Shopware\PayPalSDK\Contract\Struct\V2\Order\PaymentSource\VaultedPaymentSourceInterface;
use Shopware\PayPalSDK\Struct\Pattern;
use Shopware\PayPalSDK\Struct\V2\Common\Address;
use Shopware\PayPalSDK\Struct\V2\Common\Name;
use Shopware\PayPalSDK\Struct\V2\Common\PhoneNumber;
use Shopware\PayPalSDK\Struct\V2\Order\PaymentSource\Common\Attributes;

#[OA\Schema(
    schema: 'paypal_v2_order_payment_source_venmo',
    required: ['email_address', 'user_name', 'account_id', 'name', 'address']
)]
class Venmo extends AbstractPaymentSource implements VaultedPaymentSourceInterface
{
    #[OA\Property(property: 'email_address', type: 'string', minLength: 3, maxLength: 254, pattern: Pattern::CONTAINS_EMAIL_ADDRESS)]
    protected string $emailAddress;

    #[OA\Property(property: 'user_name', readOnly: true, type: 'string', minLength: 1, maxLength: 50, pattern: Pattern::ALNUM_UNDERSCORE_HYPHEN_OR_EMPTY)]
    protected string $userName;

    #[OA\Property(property: 'account_id', readOnly: true, type: 'string', minLength: 13, maxLength: 13, pattern: Pattern::ACCOUNT_ID)]
    protected string $accountId;

    #[OA\Property(property: 'vault_id', type: 'string', minLength: 1, maxLength: 255, pattern: Pattern::ALNUM_UNDERSCORE_HYPHEN)]
    protected ?string $vaultId = null;

    #[OA\Property(property: 'name', readOnly: true, ref: Name::class)]
    protected Name $name;

    #[OA\Property(property: 'phone_number', ref: PhoneNumber::class)]
    protected ?PhoneNumber $phoneNumber = null;

    #[OA\Property(property: 'address', readOnly: true, ref: Address::class)]
    protected Address $address;

    #[OA\Property(property: 'attributes', ref: Attributes::class)]
    protected ?Attributes $attributes = null;

    public function getEmailAddress(): string
    {
        return $this->emailAddress;
    }

    public function setEmailAddress(string $emailAddress): void
    {
        $this->emailAddress = $emailAddress;
    }

    public function getUserName(): string
    {
        return $this->userName;
    }

    public function setUserName(string $userName): void
    {
        $this->userName = $userName;
    }

    public function getAccountId(): string
    {
        return $this->accountId;
    }

    public function setAccountId(string $accountId): void
    {
        $this->accountId = $accountId;
    }

    public function getVaultId(): ?string
    {
        return $this->vaultId;
    }

    public function setVaultId(?string $vaultId): void
    {
        $this->vaultId = $vaultId;
    }

    public function getName(): Name
    {
        return $this->name;
    }

    public function setName(Name $name): void
    {
        $this->name = $name;
    }

    public function getPhoneNumber(): ?PhoneNumber
    {
        return $this->phoneNumber;
    }

    public function setPhoneNumber(?PhoneNumber $phoneNumber): void
    {
        $this->phoneNumber = $phoneNumber;
    }

    public function getAddress(): Address
    {
        return $this->address;
    }

    public function setAddress(Address $address): void
    {
        $this->address = $address;
    }

    public function getAttributes(): ?Attributes
    {
        return $this->attributes;
    }

    public function setAttributes(?Attributes $attributes): void
    {
        $this->attributes = $attributes;
    }

    public function getVaultIdentifier(): string
    {
        return isset($this->userName) ? \sprintf('@%s', $this->userName) : $this->emailAddress;
    }
}
