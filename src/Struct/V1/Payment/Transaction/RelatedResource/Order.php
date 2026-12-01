<?php declare(strict_types=1);
/*
 * (c) shopware AG <info@shopware.com>
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Shopware\PayPalSDK\Struct\V1\Payment\Transaction\RelatedResource;

use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'paypal_v1_payment_transaction_related_resource_order',
    required: ['id', 'state', 'amount', 'create_time']
)]
class Order extends RelatedResource
{
    #[OA\Property(property: 'reason_code', type: 'string')]
    protected ?string $reasonCode = null;

    public function getReasonCode(): ?string
    {
        return $this->reasonCode;
    }

    public function setReasonCode(?string $reasonCode): void
    {
        $this->reasonCode = $reasonCode;
    }
}
