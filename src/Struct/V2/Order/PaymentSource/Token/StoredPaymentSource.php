<?php declare(strict_types=1);
/*
 * (c) shopware AG <info@shopware.com>
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Shopware\PayPalSDK\Struct\V2\Order\PaymentSource\Token;

use OpenApi\Attributes as OA;
use Shopware\PayPalSDK\Struct\Struct;

#[OA\Schema(
    schema: 'paypal_v2_order_payment_source_token_stored_payment_source',
    required: ['payment_initiator', 'payment_type', 'usage']
)]
class StoredPaymentSource extends Struct
{
    #[OA\Property(property: 'payment_initiator', type: 'string')]
    protected string $paymentInitiator;

    #[OA\Property(property: 'payment_type', type: 'string')]
    protected string $paymentType;

    #[OA\Property(property: 'usage', type: 'string')]
    protected string $usage;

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
}
