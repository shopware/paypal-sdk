<?php declare(strict_types=1);
/*
 * (c) shopware AG <info@shopware.com>
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Shopware\PayPalSDK\Struct\V1\Disputes\Item\Extensions;

use OpenApi\Attributes as OA;
use Shopware\PayPalSDK\Struct\Struct;
use Shopware\PayPalSDK\Struct\V1\Disputes\Item\Extensions\BillingDisputeProperties\CanceledRecurringBilling;
use Shopware\PayPalSDK\Struct\V1\Disputes\Item\Extensions\BillingDisputeProperties\CreditNotProcessed;
use Shopware\PayPalSDK\Struct\V1\Disputes\Item\Extensions\BillingDisputeProperties\DuplicateTransaction;
use Shopware\PayPalSDK\Struct\V1\Disputes\Item\Extensions\BillingDisputeProperties\IncorrectTransactionAmount;
use Shopware\PayPalSDK\Struct\V1\Disputes\Item\Extensions\BillingDisputeProperties\PaymentByOtherMeans;

#[OA\Schema(schema: 'paypal_v1_disputes_item_extensions_billing_dispute_properties')]
class BillingDisputeProperties extends Struct
{
    #[OA\Property(property: 'duplicate_transaction', ref: DuplicateTransaction::class)]
    protected ?DuplicateTransaction $duplicateTransaction = null;

    #[OA\Property(property: 'incorrect_transaction_amount', ref: IncorrectTransactionAmount::class)]
    protected ?IncorrectTransactionAmount $incorrectTransactionAmount = null;

    #[OA\Property(property: 'payment_by_other_means', ref: PaymentByOtherMeans::class)]
    protected ?PaymentByOtherMeans $paymentByOtherMeans = null;

    #[OA\Property(property: 'credit_not_processed', ref: CreditNotProcessed::class)]
    protected ?CreditNotProcessed $creditNotProcessed = null;

    #[OA\Property(property: 'canceled_recurring_billing', ref: CanceledRecurringBilling::class)]
    protected ?CanceledRecurringBilling $canceledRecurringBilling = null;

    public function getDuplicateTransaction(): ?DuplicateTransaction
    {
        return $this->duplicateTransaction;
    }

    public function setDuplicateTransaction(?DuplicateTransaction $duplicateTransaction): void
    {
        $this->duplicateTransaction = $duplicateTransaction;
    }

    public function getIncorrectTransactionAmount(): ?IncorrectTransactionAmount
    {
        return $this->incorrectTransactionAmount;
    }

    public function setIncorrectTransactionAmount(?IncorrectTransactionAmount $incorrectTransactionAmount): void
    {
        $this->incorrectTransactionAmount = $incorrectTransactionAmount;
    }

    public function getPaymentByOtherMeans(): ?PaymentByOtherMeans
    {
        return $this->paymentByOtherMeans;
    }

    public function setPaymentByOtherMeans(?PaymentByOtherMeans $paymentByOtherMeans): void
    {
        $this->paymentByOtherMeans = $paymentByOtherMeans;
    }

    public function getCreditNotProcessed(): ?CreditNotProcessed
    {
        return $this->creditNotProcessed;
    }

    public function setCreditNotProcessed(?CreditNotProcessed $creditNotProcessed): void
    {
        $this->creditNotProcessed = $creditNotProcessed;
    }

    public function getCanceledRecurringBilling(): ?CanceledRecurringBilling
    {
        return $this->canceledRecurringBilling;
    }

    public function setCanceledRecurringBilling(?CanceledRecurringBilling $canceledRecurringBilling): void
    {
        $this->canceledRecurringBilling = $canceledRecurringBilling;
    }
}
