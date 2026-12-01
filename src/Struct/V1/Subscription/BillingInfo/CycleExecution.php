<?php declare(strict_types=1);
/*
 * (c) shopware AG <info@shopware.com>
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Shopware\PayPalSDK\Struct\V1\Subscription\BillingInfo;

use OpenApi\Attributes as OA;
use Shopware\PayPalSDK\Struct\Struct;

/**
 * @experimental
 */
#[OA\Schema(
    schema: 'paypal_v1_subscription_billing_info_cycle_execution',
    required: ['tenure_type', 'sequence', 'cycles_completed', 'cycles_remaining', 'total_cycles']
)]
class CycleExecution extends Struct
{
    #[OA\Property(property: 'tenure_type', type: 'string')]
    protected string $tenureType;

    #[OA\Property(property: 'sequence', type: 'integer')]
    protected int $sequence;

    #[OA\Property(property: 'cycles_completed', type: 'integer')]
    protected int $cyclesCompleted;

    #[OA\Property(property: 'cycles_remaining', type: 'integer')]
    protected int $cyclesRemaining;

    #[OA\Property(property: 'total_cycles', type: 'integer')]
    protected int $totalCycles;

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

    public function getCyclesCompleted(): int
    {
        return $this->cyclesCompleted;
    }

    public function setCyclesCompleted(int $cyclesCompleted): void
    {
        $this->cyclesCompleted = $cyclesCompleted;
    }

    public function getCyclesRemaining(): int
    {
        return $this->cyclesRemaining;
    }

    public function setCyclesRemaining(int $cyclesRemaining): void
    {
        $this->cyclesRemaining = $cyclesRemaining;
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
