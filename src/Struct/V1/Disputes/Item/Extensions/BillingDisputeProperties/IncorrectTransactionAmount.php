<?php declare(strict_types=1);
/*
 * (c) shopware AG <info@shopware.com>
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Shopware\PayPalSDK\Struct\V1\Disputes\Item\Extensions\BillingDisputeProperties;

use OpenApi\Attributes as OA;
use Shopware\PayPalSDK\Struct\Pattern;
use Shopware\PayPalSDK\Struct\Struct;
use Shopware\PayPalSDK\Struct\V1\Common\Money;

#[OA\Schema(
    schema: 'paypal_v1_disputes_item_extensions_billing_dispute_properties_incorrect_transaction_amount',
    required: ['correct_transaction_amount']
)]
class IncorrectTransactionAmount extends Struct
{
    #[OA\Property(property: 'correct_transaction_amount', ref: Money::class)]
    protected Money $correctTransactionAmount;

    #[OA\Property(property: 'correct_transaction_time', type: 'string', format: 'date-time', minLength: 20, maxLength: 64, pattern: Pattern::DATE_TIME)]
    protected ?string $correctTransactionTime = null;

    public function getCorrectTransactionAmount(): Money
    {
        return $this->correctTransactionAmount;
    }

    public function setCorrectTransactionAmount(Money $correctTransactionAmount): void
    {
        $this->correctTransactionAmount = $correctTransactionAmount;
    }

    public function getCorrectTransactionTime(): ?string
    {
        return $this->correctTransactionTime;
    }

    public function setCorrectTransactionTime(?string $correctTransactionTime): void
    {
        $this->correctTransactionTime = $correctTransactionTime;
    }
}
