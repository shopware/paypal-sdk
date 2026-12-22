<?php declare(strict_types=1);
/*
 * (c) shopware AG <info@shopware.com>
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Shopware\PayPalSDK\Struct\V1\Reporting\Transactions;

use OpenApi\Attributes as OA;
use Shopware\PayPalSDK\Struct\Pattern;
use Shopware\PayPalSDK\Struct\Struct;
use Shopware\PayPalSDK\Struct\V1\Reporting\Money;

#[OA\Schema(schema: 'paypal_v1_reporting_transactions_transaction_info')]
class TransactionInfo extends Struct
{
    /* PayPal or merchant rules denied the transaction. */
    public const string TRANSACTION_STATUS_DENIED = 'D';

    /* The transaction was created but waits for another payment process to complete, such as an ACH transaction. */
    public const string TRANSACTION_STATUS_PENDING = 'P';

    /* The transaction successfully completed without a denial and after any pending statuses. */
    public const string TRANSACTION_STATUS_SUCCESS = 'S';

    /* A successful transaction was reversed and funds were refunded to the original sender. */
    public const string TRANSACTION_STATUS_REVERSED = 'V';

    #[OA\Property(property: 'paypal_account_id', type: 'string', minLength: 1, maxLength: 24, pattern: Pattern::ALNUM_OR_EMPTY)]
    protected ?string $paypalAccountId = null;

    #[OA\Property(property: 'transaction_id', type: 'string', minLength: 1, maxLength: 24, pattern: Pattern::ALNUM_OR_EMPTY)]
    protected ?string $transactionId = null;

    #[OA\Property(property: 'paypal_reference_id', type: 'string', minLength: 1, maxLength: 24, pattern: Pattern::ALNUM_OR_EMPTY)]
    protected ?string $paypalReferenceId = null;

    #[OA\Property(property: 'paypal_reference_id_type', type: 'string', minLength: 3, maxLength: 3, pattern: Pattern::ALNUM_OR_EMPTY)]
    protected ?string $paypalReferenceIdType = null;

    #[OA\Property(property: 'transaction_event_code', type: 'string', minLength: 1, maxLength: 5, pattern: Pattern::ALNUM_OR_EMPTY)]
    protected ?string $transactionEventCode = null;

    #[OA\Property(property: 'transaction_initiation_date', type: 'string', format: 'date-time', minLength: 20, maxLength: 64, pattern: Pattern::DATE_TIME)]
    protected ?string $transactionInitiationDate = null;

    #[OA\Property(property: 'transaction_updated_date', type: 'string', format: 'date-time', minLength: 20, maxLength: 64, pattern: Pattern::DATE_TIME)]
    protected ?string $transactionUpdatedDate = null;

    #[OA\Property(property: 'transaction_amount', ref: Money::class)]
    protected ?Money $transactionAmount = null;

    #[OA\Property(property: 'fee_amount', ref: Money::class)]
    protected ?Money $feeAmount = null;

    #[OA\Property(property: 'discount_amount', ref: Money::class)]
    protected ?Money $discountAmount = null;

    #[OA\Property(property: 'insurance_amount', ref: Money::class)]
    protected ?Money $insuranceAmount = null;

    #[OA\Property(property: 'sales_tax_amount', ref: Money::class)]
    protected ?Money $salesTaxAmount = null;

    #[OA\Property(property: 'shipping_amount', ref: Money::class)]
    protected ?Money $shippingAmount = null;

    #[OA\Property(property: 'shipping_discount_amount', ref: Money::class)]
    protected ?Money $shippingDiscountAmount = null;

    #[OA\Property(property: 'shipping_tax_amount', ref: Money::class)]
    protected ?Money $shippingTaxAmount = null;

    #[OA\Property(property: 'other_amount', ref: Money::class)]
    protected ?Money $otherAmount = null;

    #[OA\Property(property: 'tip_amount', ref: Money::class)]
    protected ?Money $tipAmount = null;

    #[OA\Property(property: 'transaction_status', type: 'string', minLength: 1, maxLength: 1, pattern: Pattern::ALNUM_OR_EMPTY)]
    protected ?string $transactionStatus = null;

    #[OA\Property(property: 'transaction_subject', type: 'string', minLength: 1, maxLength: 256, pattern: Pattern::TEXT)]
    protected ?string $transactionSubject = null;

    #[OA\Property(property: 'transaction_note', type: 'string', minLength: 1, maxLength: 4000, pattern: Pattern::TEXT)]
    protected ?string $transactionNote = null;

    #[OA\Property(property: 'payment_tracking_id', type: 'string', minLength: 1, maxLength: 127, pattern: Pattern::ALNUM_OR_EMPTY)]
    protected ?string $paymentTrackingId = null;

    #[OA\Property(property: 'bank_reference_id', type: 'string', minLength: 1, maxLength: 127, pattern: Pattern::ALNUM_OR_EMPTY)]
    protected ?string $bankReferenceId = null;

    #[OA\Property(property: 'ending_balance', ref: Money::class)]
    protected ?Money $endingBalance = null;

    #[OA\Property(property: 'available_balance', ref: Money::class)]
    protected ?Money $availableBalance = null;

    #[OA\Property(property: 'invoice_id', type: 'string', minLength: 1, maxLength: 127, pattern: Pattern::TEXT)]
    protected ?string $invoiceId = null;

    #[OA\Property(property: 'custom_field', type: 'string', minLength: 1, maxLength: 127, pattern: Pattern::TEXT)]
    protected ?string $customField = null;

    #[OA\Property(property: 'protection_eligibility', type: 'string', minLength: 1, maxLength: 2, pattern: Pattern::ALNUM_OR_EMPTY)]
    protected ?string $protectionEligibility = null;

    #[OA\Property(property: 'credit_term', type: 'string', minLength: 1, maxLength: 25, pattern: Pattern::ALNUM_DOT_OR_EMPTY)]
    protected ?string $creditTerm = null;

    #[OA\Property(property: 'credit_transactional_fee', ref: Money::class)]
    protected ?Money $creditTransactionalFee = null;

    #[OA\Property(property: 'credit_promotional_fee', ref: Money::class)]
    protected ?Money $creditPromotionalFee = null;

    #[OA\Property(property: 'annual_percentage_rate', type: 'string', pattern: Pattern::DECIMAL)]
    protected ?string $annualPercentageRate = null;

    #[OA\Property(property: 'payment_method_type', type: 'string', minLength: 1, maxLength: 20, pattern: Pattern::ALNUM_HYPHEN_OR_EMPTY)]
    protected ?string $paymentMethodType = null;

    #[OA\Property(property: 'instrument_type', type: 'string', minLength: 1, maxLength: 64)]
    protected ?string $instrumentType = null;

    #[OA\Property(property: 'instrument_sub_type', type: 'string', minLength: 1, maxLength: 64)]
    protected ?string $instrumentSubType = null;

    public function getPaypalAccountId(): ?string
    {
        return $this->paypalAccountId;
    }

    public function setPaypalAccountId(?string $paypalAccountId): void
    {
        $this->paypalAccountId = $paypalAccountId;
    }

    public function getTransactionId(): ?string
    {
        return $this->transactionId;
    }

    public function setTransactionId(?string $transactionId): void
    {
        $this->transactionId = $transactionId;
    }

    public function getPaypalReferenceId(): ?string
    {
        return $this->paypalReferenceId;
    }

    public function setPaypalReferenceId(?string $paypalReferenceId): void
    {
        $this->paypalReferenceId = $paypalReferenceId;
    }

    public function getPaypalReferenceIdType(): ?string
    {
        return $this->paypalReferenceIdType;
    }

    public function setPaypalReferenceIdType(?string $paypalReferenceIdType): void
    {
        $this->paypalReferenceIdType = $paypalReferenceIdType;
    }

    public function getTransactionEventCode(): ?string
    {
        return $this->transactionEventCode;
    }

    public function setTransactionEventCode(?string $transactionEventCode): void
    {
        $this->transactionEventCode = $transactionEventCode;
    }

    public function getTransactionInitiationDate(): ?string
    {
        return $this->transactionInitiationDate;
    }

    public function setTransactionInitiationDate(?string $transactionInitiationDate): void
    {
        $this->transactionInitiationDate = $transactionInitiationDate;
    }

    public function getTransactionUpdatedDate(): ?string
    {
        return $this->transactionUpdatedDate;
    }

    public function setTransactionUpdatedDate(?string $transactionUpdatedDate): void
    {
        $this->transactionUpdatedDate = $transactionUpdatedDate;
    }

    public function getTransactionAmount(): ?Money
    {
        return $this->transactionAmount;
    }

    public function setTransactionAmount(?Money $transactionAmount): void
    {
        $this->transactionAmount = $transactionAmount;
    }

    public function getFeeAmount(): ?Money
    {
        return $this->feeAmount;
    }

    public function setFeeAmount(?Money $feeAmount): void
    {
        $this->feeAmount = $feeAmount;
    }

    public function getDiscountAmount(): ?Money
    {
        return $this->discountAmount;
    }

    public function setDiscountAmount(?Money $discountAmount): void
    {
        $this->discountAmount = $discountAmount;
    }

    public function getInsuranceAmount(): ?Money
    {
        return $this->insuranceAmount;
    }

    public function setInsuranceAmount(?Money $insuranceAmount): void
    {
        $this->insuranceAmount = $insuranceAmount;
    }

    public function getSalesTaxAmount(): ?Money
    {
        return $this->salesTaxAmount;
    }

    public function setSalesTaxAmount(?Money $salesTaxAmount): void
    {
        $this->salesTaxAmount = $salesTaxAmount;
    }

    public function getShippingAmount(): ?Money
    {
        return $this->shippingAmount;
    }

    public function setShippingAmount(?Money $shippingAmount): void
    {
        $this->shippingAmount = $shippingAmount;
    }

    public function getShippingDiscountAmount(): ?Money
    {
        return $this->shippingDiscountAmount;
    }

    public function setShippingDiscountAmount(?Money $shippingDiscountAmount): void
    {
        $this->shippingDiscountAmount = $shippingDiscountAmount;
    }

    public function getShippingTaxAmount(): ?Money
    {
        return $this->shippingTaxAmount;
    }

    public function setShippingTaxAmount(?Money $shippingTaxAmount): void
    {
        $this->shippingTaxAmount = $shippingTaxAmount;
    }

    public function getOtherAmount(): ?Money
    {
        return $this->otherAmount;
    }

    public function setOtherAmount(?Money $otherAmount): void
    {
        $this->otherAmount = $otherAmount;
    }

    public function getTipAmount(): ?Money
    {
        return $this->tipAmount;
    }

    public function setTipAmount(?Money $tipAmount): void
    {
        $this->tipAmount = $tipAmount;
    }

    public function getTransactionStatus(): ?string
    {
        return $this->transactionStatus;
    }

    public function setTransactionStatus(?string $transactionStatus): void
    {
        $this->transactionStatus = $transactionStatus;
    }

    public function getTransactionSubject(): ?string
    {
        return $this->transactionSubject;
    }

    public function setTransactionSubject(?string $transactionSubject): void
    {
        $this->transactionSubject = $transactionSubject;
    }

    public function getTransactionNote(): ?string
    {
        return $this->transactionNote;
    }

    public function setTransactionNote(?string $transactionNote): void
    {
        $this->transactionNote = $transactionNote;
    }

    public function getPaymentTrackingId(): ?string
    {
        return $this->paymentTrackingId;
    }

    public function setPaymentTrackingId(?string $paymentTrackingId): void
    {
        $this->paymentTrackingId = $paymentTrackingId;
    }

    public function getBankReferenceId(): ?string
    {
        return $this->bankReferenceId;
    }

    public function setBankReferenceId(?string $bankReferenceId): void
    {
        $this->bankReferenceId = $bankReferenceId;
    }

    public function getEndingBalance(): ?Money
    {
        return $this->endingBalance;
    }

    public function setEndingBalance(?Money $endingBalance): void
    {
        $this->endingBalance = $endingBalance;
    }

    public function getAvailableBalance(): ?Money
    {
        return $this->availableBalance;
    }

    public function setAvailableBalance(?Money $availableBalance): void
    {
        $this->availableBalance = $availableBalance;
    }

    public function getInvoiceId(): ?string
    {
        return $this->invoiceId;
    }

    public function setInvoiceId(?string $invoiceId): void
    {
        $this->invoiceId = $invoiceId;
    }

    public function getCustomField(): ?string
    {
        return $this->customField;
    }

    public function setCustomField(?string $customField): void
    {
        $this->customField = $customField;
    }

    public function getProtectionEligibility(): ?string
    {
        return $this->protectionEligibility;
    }

    public function setProtectionEligibility(?string $protectionEligibility): void
    {
        $this->protectionEligibility = $protectionEligibility;
    }

    public function getCreditTerm(): ?string
    {
        return $this->creditTerm;
    }

    public function setCreditTerm(?string $creditTerm): void
    {
        $this->creditTerm = $creditTerm;
    }

    public function getCreditTransactionalFee(): ?Money
    {
        return $this->creditTransactionalFee;
    }

    public function setCreditTransactionalFee(?Money $creditTransactionalFee): void
    {
        $this->creditTransactionalFee = $creditTransactionalFee;
    }

    public function getCreditPromotionalFee(): ?Money
    {
        return $this->creditPromotionalFee;
    }

    public function setCreditPromotionalFee(?Money $creditPromotionalFee): void
    {
        $this->creditPromotionalFee = $creditPromotionalFee;
    }

    public function getAnnualPercentageRate(): ?string
    {
        return $this->annualPercentageRate;
    }

    public function setAnnualPercentageRate(?string $annualPercentageRate): void
    {
        $this->annualPercentageRate = $annualPercentageRate;
    }

    public function getPaymentMethodType(): ?string
    {
        return $this->paymentMethodType;
    }

    public function setPaymentMethodType(?string $paymentMethodType): void
    {
        $this->paymentMethodType = $paymentMethodType;
    }

    public function getInstrumentType(): ?string
    {
        return $this->instrumentType;
    }

    public function setInstrumentType(?string $instrumentType): void
    {
        $this->instrumentType = $instrumentType;
    }

    public function getInstrumentSubType(): ?string
    {
        return $this->instrumentSubType;
    }

    public function setInstrumentSubType(?string $instrumentSubType): void
    {
        $this->instrumentSubType = $instrumentSubType;
    }
}
