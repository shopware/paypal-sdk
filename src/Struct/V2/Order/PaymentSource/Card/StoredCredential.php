<?php declare(strict_types=1);
/*
 * (c) shopware AG <info@shopware.com>
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Shopware\PayPalSDK\Struct\V2\Order\PaymentSource\Card;

use OpenApi\Attributes as OA;
use Shopware\PayPalSDK\Struct\Struct;
use Shopware\PayPalSDK\Struct\V2\Order\PaymentSource\Card\StoredCredential\NetworkTransactionReference;

#[OA\Schema(
    schema: 'paypal_v2_order_payment_source_card_stored_credential',
    required: ['payment_initiator', 'payment_type', 'usage']
)]
class StoredCredential extends Struct
{
    public const string PAYMENT_INITIATOR_MERCHANT = 'MERCHANT';
    public const string PAYMENT_INITIATOR_CUSTOMER = 'CUSTOMER';

    public const string PAYMENT_TYPE_ONE_TIME = 'ONE_TIME';
    public const string PAYMENT_TYPE_RECURRING = 'RECURRING';
    public const string PAYMENT_TYPE_UNSCHEDULED = 'UNSCHEDULED';

    public const string USAGE_FIRST = 'FIRST';
    public const string USAGE_SUBSEQUENT = 'SUBSEQUENT';
    public const string USAGE_DERIVED = 'DERIVED';

    #[OA\Property(property: 'payment_initiator', type: 'string', enum: [self::PAYMENT_INITIATOR_MERCHANT, self::PAYMENT_INITIATOR_CUSTOMER])]
    protected string $paymentInitiator;

    #[OA\Property(property: 'payment_type', type: 'string', enum: [self::PAYMENT_TYPE_RECURRING, self::PAYMENT_TYPE_ONE_TIME, self::PAYMENT_TYPE_UNSCHEDULED])]
    protected string $paymentType;

    #[OA\Property(property: 'usage', type: 'string', enum: [self::USAGE_DERIVED, self::USAGE_FIRST, self::USAGE_SUBSEQUENT])]
    protected string $usage;

    #[OA\Property(property: 'previous_network_transaction_reference', ref: NetworkTransactionReference::class)]
    protected ?NetworkTransactionReference $previousNetworkTransactionReference = null;

    public function getPaymentInitiator(): string
    {
        return $this->paymentInitiator;
    }

    public function setPaymentInitiator(string $paymentInitiator): void
    {
        $this->paymentInitiator = $paymentInitiator;
    }

    public function getPaymentType(): string
    {
        return $this->paymentType;
    }

    public function setPaymentType(string $paymentType): void
    {
        $this->paymentType = $paymentType;
    }

    public function getUsage(): string
    {
        return $this->usage;
    }

    public function setUsage(string $usage): void
    {
        $this->usage = $usage;
    }

    public function getPreviousNetworkTransactionReference(): ?NetworkTransactionReference
    {
        return $this->previousNetworkTransactionReference;
    }

    public function setPreviousNetworkTransactionReference(?NetworkTransactionReference $previousNetworkTransactionReference): void
    {
        $this->previousNetworkTransactionReference = $previousNetworkTransactionReference;
    }
}
