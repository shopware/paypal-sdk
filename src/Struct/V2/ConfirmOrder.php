<?php declare(strict_types=1);
/*
 * (c) shopware AG <info@shopware.com>
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Shopware\PayPalSDK\Struct\V2;

use OpenApi\Attributes as OA;
use Shopware\PayPalSDK\Struct\Struct;
use Shopware\PayPalSDK\Struct\V2\Order\PaymentSource;

/**
 * @see https://developer.paypal.com/docs/api/orders/v2/#orders_confirm
 */
#[OA\Schema(schema: 'paypal_v2_confirm_order', required: ['payment_source'])]
class ConfirmOrder extends Struct
{
    #[OA\Property(property: 'payment_source', ref: PaymentSource::class)]
    protected PaymentSource $paymentSource;

    public function getPaymentSource(): PaymentSource
    {
        return $this->paymentSource;
    }

    public function setPaymentSource(PaymentSource $paymentSource): void
    {
        $this->paymentSource = $paymentSource;
    }
}
