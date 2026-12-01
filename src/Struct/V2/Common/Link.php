<?php declare(strict_types=1);
/*
 * (c) shopware AG <info@shopware.com>
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Shopware\PayPalSDK\Struct\V2\Common;

use OpenApi\Attributes as OA;
use Shopware\PayPalSDK\Struct\Struct;

#[OA\Schema(schema: 'paypal_v2_common_link', required: ['href', 'rel', 'method'])]
class Link extends Struct
{
    public const string RELATION_APPROVE = 'approve';
    public const string RELATION_PAYER_ACTION = 'payer-action';
    public const string RELATION_UP = 'up';
    public const string RELATION_ACTION_URL = 'action_url';

    #[OA\Property(property: 'href', type: 'string')]
    protected string $href;

    #[OA\Property(property: 'rel', type: 'string')]
    protected string $rel;

    #[OA\Property(property: 'method', type: 'string')]
    protected string $method;

    #[OA\Property(property: 'encType', type: 'string')]
    protected ?string $encType = null;

    protected static function jsonKeys(): array
    {
        return ['encType' => 'encType'];
    }

    public function getHref(): string
    {
        return $this->href;
    }

    public function setHref(string $href): void
    {
        $this->href = $href;
    }

    public function getRel(): string
    {
        return $this->rel;
    }

    public function setRel(string $rel): void
    {
        $this->rel = $rel;
    }

    public function getMethod(): string
    {
        return $this->method;
    }

    public function setMethod(string $method): void
    {
        $this->method = $method;
    }

    public function getEncType(): ?string
    {
        return $this->encType;
    }

    public function setEncType(?string $encType): void
    {
        $this->encType = $encType;
    }
}
