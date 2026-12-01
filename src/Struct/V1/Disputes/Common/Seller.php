<?php declare(strict_types=1);
/*
 * (c) shopware AG <info@shopware.com>
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Shopware\PayPalSDK\Struct\V1\Disputes\Common;

use OpenApi\Attributes as OA;
use Shopware\PayPalSDK\Struct\Pattern;
use Shopware\PayPalSDK\Struct\Struct;

#[OA\Schema(schema: 'paypal_v1_disputes_common_seller', required: ['merchant_id'])]
class Seller extends Struct
{
    #[OA\Property(property: 'email', type: 'string', format: 'email', minLength: 3, maxLength: 254, pattern: Pattern::EMAIL_ADDRESS)]
    protected ?string $email = null;

    #[OA\Property(property: 'merchant_id', type: 'string', minLength: 1, maxLength: 255, pattern: Pattern::DISPUTE_MERCHANT_ID)]
    protected string $merchantId;

    #[OA\Property(property: 'name', type: 'string', minLength: 1, maxLength: 2000, pattern: Pattern::NAME)]
    protected ?string $name = null;

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function setEmail(?string $email): void
    {
        $this->email = $email;
    }

    public function getMerchantId(): string
    {
        return $this->merchantId;
    }

    public function setMerchantId(string $merchantId): void
    {
        $this->merchantId = $merchantId;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(?string $name): void
    {
        $this->name = $name;
    }
}
