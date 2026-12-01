<?php declare(strict_types=1);
/*
 * (c) shopware AG <info@shopware.com>
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Shopware\PayPalSDK\Struct\V2\Order\PaymentSource\Klarna;

use OpenApi\Attributes as OA;
use Shopware\PayPalSDK\Struct\Struct;

#[OA\Schema(schema: 'paypal_v2_order_payment_source_klarna_authorization_context', required: ['authorization_expiry'])]
class AuthorizationContext extends Struct
{
    #[OA\Property(property: 'authorization_expiry', type: 'string')]
    protected string $authorizationExpiry;

    public function getAuthorizationExpiry(): string
    {
        return $this->authorizationExpiry;
    }

    public function setAuthorizationExpiry(string $authorizationExpiry): void
    {
        $this->authorizationExpiry = $authorizationExpiry;
    }
}
