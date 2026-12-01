<?php declare(strict_types=1);
/*
 * (c) shopware AG <info@shopware.com>
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Shopware\PayPalSDK\Struct\V1\Disputes\Item;

use OpenApi\Attributes as OA;
use Shopware\PayPalSDK\Struct\Pattern;
use Shopware\PayPalSDK\Struct\Struct;
use Shopware\PayPalSDK\Struct\V1\Common\Money;

#[OA\Schema(schema: 'paypal_v1_disputes_item_dispute_outcome', required: ['outcome_code'])]
class DisputeOutcome extends Struct
{
    #[OA\Property(property: 'outcome_code', type: 'string', minLength: 1, maxLength: 255, pattern: Pattern::UPPER_ALNUM_UNDERSCORE)]
    protected string $outcomeCode;

    #[OA\Property(property: 'amount_refunded', ref: Money::class)]
    protected ?Money $amountRefunded = null;

    public function getOutcomeCode(): string
    {
        return $this->outcomeCode;
    }

    public function setOutcomeCode(string $outcomeCode): void
    {
        $this->outcomeCode = $outcomeCode;
    }

    public function getAmountRefunded(): ?Money
    {
        return $this->amountRefunded;
    }

    public function setAmountRefunded(?Money $amountRefunded): void
    {
        $this->amountRefunded = $amountRefunded;
    }
}
