<?php declare(strict_types=1);
/*
 * (c) shopware AG <info@shopware.com>
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Shopware\PayPalSDK\Struct\V1\Plan;

use OpenApi\Attributes as OA;
use Shopware\PayPalSDK\Struct\Struct;
use Shopware\PayPalSDK\Struct\V1\Plan\BillingCycle\Frequency;
use Shopware\PayPalSDK\Struct\V1\Plan\BillingCycle\PricingScheme;

/**
 * @experimental
 */
#[OA\Schema(
    schema: 'paypal_v1_plan_billing_cycle',
    required: ['frequency', 'tenure_type', 'sequence', 'pricing_scheme', 'total_cycles']
)]
class BillingCycle extends Struct
{
    #[OA\Property(property: 'frequency', ref: Frequency::class)]
    protected Frequency $frequency;

    #[OA\Property(property: 'tenure_type', type: 'string')]
    protected string $tenureType;

    #[OA\Property(property: 'sequence', type: 'integer')]
    protected int $sequence;

    #[OA\Property(property: 'pricing_scheme', ref: PricingScheme::class)]
    protected PricingScheme $pricingScheme;

    #[OA\Property(property: 'total_cycles', type: 'integer')]
    protected int $totalCycles;

    public function getFrequency(): Frequency
    {
        return $this->frequency;
    }

    public function setFrequency(Frequency $frequency): void
    {
        $this->frequency = $frequency;
    }

    public function getTenureType(): string
    {
        return $this->tenureType;
    }

    public function setTenureType(string $tenureType): void
    {
        $this->tenureType = $tenureType;
    }

    public function getSequence(): int
    {
        return $this->sequence;
    }

    public function setSequence(int $sequence): void
    {
        $this->sequence = $sequence;
    }

    public function getPricingScheme(): PricingScheme
    {
        return $this->pricingScheme;
    }

    public function setPricingScheme(PricingScheme $pricingScheme): void
    {
        $this->pricingScheme = $pricingScheme;
    }

    public function getTotalCycles(): int
    {
        return $this->totalCycles;
    }

    public function setTotalCycles(int $totalCycles): void
    {
        $this->totalCycles = $totalCycles;
    }
}
