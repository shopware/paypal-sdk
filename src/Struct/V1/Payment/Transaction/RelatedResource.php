<?php declare(strict_types=1);
/*
 * (c) shopware AG <info@shopware.com>
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Shopware\PayPalSDK\Struct\V1\Payment\Transaction;

use OpenApi\Attributes as OA;
use Shopware\PayPalSDK\Struct\ConstantsV1;
use Shopware\PayPalSDK\Struct\Struct;
use Shopware\PayPalSDK\Struct\V1\Payment\Transaction\RelatedResource\Authorization;
use Shopware\PayPalSDK\Struct\V1\Payment\Transaction\RelatedResource\Capture;
use Shopware\PayPalSDK\Struct\V1\Payment\Transaction\RelatedResource\Order;
use Shopware\PayPalSDK\Struct\V1\Payment\Transaction\RelatedResource\Refund;
use Shopware\PayPalSDK\Struct\V1\Payment\Transaction\RelatedResource\Sale;

#[OA\Schema(schema: 'paypal_v1_payment_transaction_related_resource')]
class RelatedResource extends Struct
{
    public const string SALE = ConstantsV1::INTENT_SALE;
    public const string AUTHORIZE = ConstantsV1::INTENT_AUTHORIZE;
    public const string ORDER = ConstantsV1::INTENT_ORDER;
    public const string REFUND = 'refund';
    public const string CAPTURE = 'capture';

    #[OA\Property(property: 'sale', ref: Sale::class)]
    protected ?Sale $sale = null;

    #[OA\Property(property: 'authorization', ref: Authorization::class)]
    protected ?Authorization $authorization = null;

    #[OA\Property(property: 'order', ref: Order::class)]
    protected ?Order $order = null;

    #[OA\Property(property: 'refund', ref: Refund::class)]
    protected ?Refund $refund = null;

    #[OA\Property(property: 'capture', ref: Capture::class)]
    protected ?Capture $capture = null;

    public function getSale(): ?Sale
    {
        return $this->sale;
    }

    public function setSale(?Sale $sale): void
    {
        $this->sale = $sale;
    }

    public function getAuthorization(): ?Authorization
    {
        return $this->authorization;
    }

    public function setAuthorization(?Authorization $authorization): void
    {
        $this->authorization = $authorization;
    }

    public function getOrder(): ?Order
    {
        return $this->order;
    }

    public function setOrder(?Order $order): void
    {
        $this->order = $order;
    }

    public function getRefund(): ?Refund
    {
        return $this->refund;
    }

    public function setRefund(?Refund $refund): void
    {
        $this->refund = $refund;
    }

    public function getCapture(): ?Capture
    {
        return $this->capture;
    }

    public function setCapture(?Capture $capture): void
    {
        $this->capture = $capture;
    }
}
