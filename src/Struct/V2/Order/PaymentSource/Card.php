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
use Shopware\PayPalSDK\Struct\V2\Order\PaymentSource\Card\AuthenticationResult;
use Shopware\PayPalSDK\Struct\V2\Order\PaymentSource\Card\StoredCredential;
use Shopware\PayPalSDK\Struct\V2\Order\PaymentSource\Common\Attributes;

#[OA\Schema(
    schema: 'paypal_v2_order_payment_source_card',
    required: ['last_digits', 'brand', 'type']
)]
class Card extends AbstractAPMPaymentSource implements VaultedPaymentSourceInterface
{
    #[OA\Property(property: 'last_digits', readOnly: true, type: 'string', minLength: 2, maxLength: 4, pattern: Pattern::CARD_LAST_DIGITS)]
    protected string $lastDigits;

    #[OA\Property(property: 'brand', type: 'string')]
    protected string $brand;

    #[OA\Property(property: 'type', type: 'string')]
    protected string $type;

    #[OA\Property(property: 'vault_id', type: 'string', minLength: 1, maxLength: 255, pattern: Pattern::ALNUM_UNDERSCORE_HYPHEN)]
    protected ?string $vaultId = null;

    #[OA\Property(property: 'billing_address', ref: Address::class)]
    protected ?Address $billingAddress = null;

    #[OA\Property(property: 'authentication_result', ref: AuthenticationResult::class)]
    protected ?AuthenticationResult $authenticationResult = null;

    #[OA\Property(property: 'attributes', ref: Attributes::class)]
    protected ?Attributes $attributes = null;

    #[OA\Property(property: 'stored_credential', ref: StoredCredential::class)]
    protected ?StoredCredential $storedCredential = null;

    public function getLastDigits(): string
    {
        return $this->lastDigits;
    }

    public function setLastDigits(string $lastDigits): void
    {
        $this->lastDigits = $lastDigits;
    }

    public function getBrand(): string
    {
        return $this->brand;
    }

    public function setBrand(string $brand): void
    {
        $this->brand = $brand;
    }

    public function getType(): string
    {
        return $this->type;
    }

    public function setType(string $type): void
    {
        $this->type = $type;
    }

    public function getVaultId(): ?string
    {
        return $this->vaultId;
    }

    public function setVaultId(?string $vaultId): void
    {
        $this->vaultId = $vaultId;
    }

    public function getBillingAddress(): ?Address
    {
        return $this->billingAddress;
    }

    public function setBillingAddress(?Address $billingAddress): void
    {
        $this->billingAddress = $billingAddress;
    }

    public function getAuthenticationResult(): ?AuthenticationResult
    {
        return $this->authenticationResult;
    }

    public function setAuthenticationResult(?AuthenticationResult $authenticationResult): void
    {
        $this->authenticationResult = $authenticationResult;
    }

    public function getStoredCredential(): ?StoredCredential
    {
        return $this->storedCredential;
    }

    public function setStoredCredential(?StoredCredential $storedCredential): void
    {
        $this->storedCredential = $storedCredential;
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
        return \sprintf('%s **%s', \ucfirst(\mb_strtolower($this->getBrand())), $this->getLastDigits());
    }

    public function jsonSerialize(): array
    {
        $values = parent::jsonSerialize();

        // this is inherited from APM payment source, but is actually not there
        unset($values['country_code']);

        return $values;
    }
}
