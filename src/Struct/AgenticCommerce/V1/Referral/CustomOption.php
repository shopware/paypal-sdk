<?php declare(strict_types=1);
/*
 * (c) shopware AG <info@shopware.com>
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Shopware\PayPalSDK\Struct\AgenticCommerce\V1\Referral;

use OpenApi\Attributes as OA;
use Shopware\PayPalSDK\Struct\Struct;

/**
 * @experimental
 */
#[OA\Schema(schema: 'paypal_agentic_commerce_v1_referral_custom_option', required: ['name', 'value', 'price_modifier'])]
class CustomOption extends Struct
{
    #[OA\Property(property: 'name', type: 'string')]
    protected string $name;

    #[OA\Property(property: 'value', type: 'string')]
    protected string $value;

    #[OA\Property(property: 'price_modifier', type: 'string')]
    protected string $priceModifier;

    public function getName(): string
    {
        return $this->name;
    }

    public function setName(string $name): void
    {
        $this->name = $name;
    }

    public function getValue(): string
    {
        return $this->value;
    }

    public function setValue(string $value): void
    {
        $this->value = $value;
    }

    public function getPriceModifier(): string
    {
        return $this->priceModifier;
    }

    public function setPriceModifier(string $priceModifier): void
    {
        $this->priceModifier = $priceModifier;
    }
}
