<?php declare(strict_types=1);
/*
 * (c) shopware AG <info@shopware.com>
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Shopware\PayPalSDK\Struct\V2\Order\PurchaseUnit\Payments;

use OpenApi\Attributes as OA;
use Shopware\PayPalSDK\Struct\Pattern;
use Shopware\PayPalSDK\Struct\V2\Order\PurchaseUnit\Payments\Common\SellerProtection;

#[OA\Schema(
    schema: 'paypal_v2_order_purchase_unit_payments_authorization',
    required: ['status', 'id', 'seller_protection', 'expiration_time']
)]
class Authorization extends Payment
{
    #[OA\Property(property: 'seller_protection', ref: SellerProtection::class)]
    protected SellerProtection $sellerProtection;

    #[OA\Property(property: 'expiration_time', type: 'string', minLength: 20, maxLength: 64, pattern: Pattern::DATE_TIME)]
    protected string $expirationTime;

    public function getSellerProtection(): SellerProtection
    {
        return $this->sellerProtection;
    }

    public function setSellerProtection(SellerProtection $sellerProtection): void
    {
        $this->sellerProtection = $sellerProtection;
    }

    public function getExpirationTime(): string
    {
        return $this->expirationTime;
    }

    public function setExpirationTime(string $expirationTime): void
    {
        $this->expirationTime = $expirationTime;
    }
}
