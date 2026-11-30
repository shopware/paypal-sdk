<?php declare(strict_types=1);
/*
 * (c) shopware AG <info@shopware.com>
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Shopware\PayPalSDK\Struct\V2\Order\PurchaseUnit;

use OpenApi\Attributes as OA;
use Shopware\PayPalSDK\Struct\V2\Common\Money;
use Shopware\PayPalSDK\Struct\V2\Order\PurchaseUnit\Amount\Breakdown;

#[OA\Schema(schema: 'paypal_v2_order_purchase_unit_amount')]
class Amount extends Money
{
    #[OA\Property(property: 'breakdown', ref: Breakdown::class)]
    protected ?Breakdown $breakdown = null;

    public function getBreakdown(): ?Breakdown
    {
        return $this->breakdown;
    }

    public function setBreakdown(?Breakdown $breakdown): void
    {
        $this->breakdown = $breakdown;
    }
}
