<?php declare(strict_types=1);
/*
 * (c) shopware AG <info@shopware.com>
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Shopware\PayPalSDK\Struct\V2\Order\PurchaseUnit;

use OpenApi\Attributes as OA;
use Shopware\PayPalSDK\Struct\Struct;
use Shopware\PayPalSDK\Struct\V2\Order\PurchaseUnit\Payments\Authorization;
use Shopware\PayPalSDK\Struct\V2\Order\PurchaseUnit\Payments\AuthorizationCollection;
use Shopware\PayPalSDK\Struct\V2\Order\PurchaseUnit\Payments\Capture;
use Shopware\PayPalSDK\Struct\V2\Order\PurchaseUnit\Payments\CaptureCollection;
use Shopware\PayPalSDK\Struct\V2\Order\PurchaseUnit\Payments\Refund;
use Shopware\PayPalSDK\Struct\V2\Order\PurchaseUnit\Payments\RefundCollection;

#[OA\Schema(schema: 'paypal_v2_order_purchase_unit_payments')]
class Payments extends Struct
{
    #[OA\Property(property: 'authorizations', type: 'array', items: new OA\Items(ref: Authorization::class))]
    protected ?AuthorizationCollection $authorizations = null;

    #[OA\Property(property: 'captures', type: 'array', items: new OA\Items(ref: Capture::class))]
    protected ?CaptureCollection $captures = null;

    #[OA\Property(property: 'refunds', type: 'array', items: new OA\Items(ref: Refund::class))]
    protected ?RefundCollection $refunds = null;

    public function getAuthorizations(): AuthorizationCollection
    {
        return $this->authorizations ??= new AuthorizationCollection();
    }

    public function setAuthorizations(?AuthorizationCollection $authorizations): void
    {
        $this->authorizations = $authorizations;
    }

    public function getCaptures(): CaptureCollection
    {
        return $this->captures ??= new CaptureCollection();
    }

    public function setCaptures(?CaptureCollection $captures): void
    {
        $this->captures = $captures;
    }

    public function getRefunds(): RefundCollection
    {
        return $this->refunds ??= new RefundCollection();
    }

    public function setRefunds(?RefundCollection $refunds): void
    {
        $this->refunds = $refunds;
    }
}
