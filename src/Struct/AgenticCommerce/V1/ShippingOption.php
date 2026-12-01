<?php declare(strict_types=1);
/*
 * (c) shopware AG <info@shopware.com>
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Shopware\PayPalSDK\Struct\AgenticCommerce\V1;

use OpenApi\Attributes as OA;
use Shopware\PayPalSDK\Struct\Pattern;
use Shopware\PayPalSDK\Struct\Struct;

/**
 * @experimental
 */
#[OA\Schema(
    schema: 'paypal_agentic_commerce_v1_shipping_option',
    required: ['price', 'is_selected']
)]
class ShippingOption extends Struct
{
    /**
     * Unique shipping option identifier
     */
    #[OA\Property(property: 'id', type: 'string')]
    protected ?string $id = null;

    /**
     * Display name
     */
    #[OA\Property(property: 'name', type: 'string')]
    protected ?string $name = null;

    /**
     * Detailed description
     */
    #[OA\Property(property: 'description', type: 'string')]
    protected ?string $description = null;

    #[OA\Property(property: 'price', ref: Money::class)]
    protected Money $price;

    /**
     * Whether this shipping option is currently selected
     */
    #[OA\Property(property: 'is_selected', type: 'boolean')]
    protected bool $isSelected;

    /**
     * Estimated delivery date in YYYY-MM-DD format
     */
    #[OA\Property(
        property: 'estimated_delivery',
        type: 'string',
        pattern: Pattern::DATE
    )]
    protected ?string $estimatedDelivery = null;

    public function getId(): ?string
    {
        return $this->id;
    }

    public function setId(?string $id): void
    {
        $this->id = $id;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(?string $name): void
    {
        $this->name = $name;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(?string $description): void
    {
        $this->description = $description;
    }

    public function getPrice(): Money
    {
        return $this->price;
    }

    public function setPrice(Money $price): void
    {
        $this->price = $price;
    }

    public function isSelected(): bool
    {
        return $this->isSelected;
    }

    public function setIsSelected(bool $isSelected): void
    {
        $this->isSelected = $isSelected;
    }

    public function getEstimatedDelivery(): ?string
    {
        return $this->estimatedDelivery;
    }

    public function setEstimatedDelivery(?string $estimatedDelivery): void
    {
        $this->estimatedDelivery = $estimatedDelivery;
    }
}
