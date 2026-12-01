<?php declare(strict_types=1);
/*
 * (c) shopware AG <info@shopware.com>
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Shopware\PayPalSDK\Struct\V1\Common;

use OpenApi\Attributes as OA;
use Shopware\PayPalSDK\Struct\Struct;

#[OA\Schema(schema: 'paypal_v1_common_amount', required: ['total', 'currency'])]
class Amount extends Struct
{
    #[OA\Property(property: 'total', type: 'string')]
    protected string $total;

    #[OA\Property(property: 'currency', type: 'string')]
    protected string $currency;

    #[OA\Property(property: 'details', ref: Details::class)]
    protected ?Details $details = null;

    public function getTotal(): string
    {
        return $this->total;
    }

    public function setTotal(string $total): void
    {
        $this->total = $total;
    }

    public function getCurrency(): string
    {
        return $this->currency;
    }

    public function setCurrency(string $currency): void
    {
        $this->currency = $currency;
    }

    public function getDetails(): ?Details
    {
        return $this->details;
    }

    public function setDetails(?Details $details): void
    {
        $this->details = $details;
    }
}
