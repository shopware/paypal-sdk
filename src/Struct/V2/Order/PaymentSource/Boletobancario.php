<?php declare(strict_types=1);
/*
 * (c) shopware AG <info@shopware.com>
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Shopware\PayPalSDK\Struct\V2\Order\PaymentSource;

use OpenApi\Attributes as OA;
use Shopware\PayPalSDK\Struct\V2\Common\Address;
use Shopware\PayPalSDK\Struct\V2\Order\PaymentSource\Boletobancario\TaxInfo;

#[OA\Schema(
    schema: 'paypal_v2_order_payment_source_boletobancario',
    required: ['email', 'expiry_date', 'tax_info', 'billing_address']
)]
class Boletobancario extends AbstractAPMPaymentSource
{
    #[OA\Property(property: 'email', type: 'string')]
    protected string $email;

    #[OA\Property(property: 'expiry_date', type: 'string')]
    protected string $expiryDate;

    #[OA\Property(property: 'tax_info', ref: TaxInfo::class)]
    protected TaxInfo $taxInfo;

    #[OA\Property(property: 'billing_address', ref: Address::class)]
    protected Address $billingAddress;

    public function getEmail(): string
    {
        return $this->email;
    }

    public function setEmail(string $email): void
    {
        $this->email = $email;
    }

    public function getExpiryDate(): string
    {
        return $this->expiryDate;
    }

    public function setExpiryDate(string $expiryDate): void
    {
        $this->expiryDate = $expiryDate;
    }

    public function getTaxInfo(): TaxInfo
    {
        return $this->taxInfo;
    }

    public function setTaxInfo(TaxInfo $taxInfo): void
    {
        $this->taxInfo = $taxInfo;
    }

    public function getBillingAddress(): Address
    {
        return $this->billingAddress;
    }

    public function setBillingAddress(Address $billingAddress): void
    {
        $this->billingAddress = $billingAddress;
    }
}
