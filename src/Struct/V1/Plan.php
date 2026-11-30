<?php declare(strict_types=1);
/*
 * (c) shopware AG <info@shopware.com>
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Shopware\PayPalSDK\Struct\V1;

use OpenApi\Attributes as OA;
use Shopware\PayPalSDK\Struct\Struct;
use Shopware\PayPalSDK\Struct\V1\Plan\BillingCycle;
use Shopware\PayPalSDK\Struct\V1\Plan\BillingCycleCollection;
use Shopware\PayPalSDK\Struct\V1\Plan\PaymentPreferences;
use Shopware\PayPalSDK\Struct\V1\Plan\Taxes;

/**
 * @experimental
 */
#[OA\Schema(schema: 'paypal_v1_plan', required: ['product_id', 'name', 'status', 'payment_preferences', 'taxes'])]
class Plan extends Struct
{
    #[OA\Property(property: 'product_id', type: 'string')]
    protected string $productId;

    #[OA\Property(property: 'name', type: 'string')]
    protected string $name;

    #[OA\Property(property: 'description', type: 'string')]
    protected ?string $description = null;

    #[OA\Property(property: 'status', type: 'string')]
    protected string $status;

    #[OA\Property(property: 'billing_cycles', type: 'array', items: new OA\Items(ref: BillingCycle::class))]
    protected ?BillingCycleCollection $billingCycles = null;

    #[OA\Property(property: 'payment_preferences', ref: PaymentPreferences::class)]
    protected PaymentPreferences $paymentPreferences;

    #[OA\Property(property: 'taxes', ref: Taxes::class)]
    protected Taxes $taxes;

    public function getProductId(): string
    {
        return $this->productId;
    }

    public function setProductId(string $productId): void
    {
        $this->productId = $productId;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function setName(string $name): void
    {
        $this->name = $name;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(?string $description): void
    {
        $this->description = $description;
    }

    public function getStatus(): string
    {
        return $this->status;
    }

    public function setStatus(string $status): void
    {
        $this->status = $status;
    }

    public function getBillingCycles(): BillingCycleCollection
    {
        return $this->billingCycles ??= new BillingCycleCollection();
    }

    public function setBillingCycles(?BillingCycleCollection $billingCycles): void
    {
        $this->billingCycles = $billingCycles;
    }

    public function getPaymentPreferences(): PaymentPreferences
    {
        return $this->paymentPreferences;
    }

    public function setPaymentPreferences(PaymentPreferences $paymentPreferences): void
    {
        $this->paymentPreferences = $paymentPreferences;
    }

    public function getTaxes(): Taxes
    {
        return $this->taxes;
    }

    public function setTaxes(Taxes $taxes): void
    {
        $this->taxes = $taxes;
    }
}
