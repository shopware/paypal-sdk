<?php declare(strict_types=1);
/*
 * (c) shopware AG <info@shopware.com>
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Shopware\PayPalSDK\Struct\AgenticCommerce\V1\Value;

use OpenApi\Attributes as OA;
use Shopware\PayPalSDK\Contract\Struct\AgenticCommerce\V1\Value\ValueInterface;
use Shopware\PayPalSDK\Struct\AgenticCommerce\V1\Referral\Measurements;
use Shopware\PayPalSDK\Struct\Struct;

/**
 * @experimental
 */
#[OA\Schema(schema: 'paypal_agentic_commerce_v1_value_custom_sizing_info_value', required: ['measurements'])]
class CustomSizingInfoValue extends Struct implements ValueInterface
{
    public const string SIZE__TIGHT = 'tight';
    public const string SIZE__REGULAR = 'regular';
    public const string SIZE__LOOSE = 'loose';

    /**
     * Body measurements
     */
    #[OA\Property(property: 'measurements', ref: Measurements::class)]
    protected Measurements $measurements;

    /**
     * Fit preference
     */
    #[OA\Property(
        property: 'size_preference',
        type: 'string',
        enum: [self::SIZE__TIGHT, self::SIZE__REGULAR, self::SIZE__LOOSE],
    )]
    protected ?string $sizePreference = null;

    /**
     * Special sizing requirements
     */
    #[OA\Property(property: 'special_requirements', type: 'string')]
    protected ?string $specialRequirements = null;

    public function getMeasurements(): Measurements
    {
        return $this->measurements;
    }

    public function setMeasurements(Measurements $measurements): void
    {
        $this->measurements = $measurements;
    }

    public function getSizePreference(): ?string
    {
        return $this->sizePreference;
    }

    public function setSizePreference(?string $sizePreference): void
    {
        $this->sizePreference = $sizePreference;
    }

    public function getSpecialRequirements(): ?string
    {
        return $this->specialRequirements;
    }

    public function setSpecialRequirements(?string $specialRequirements): void
    {
        $this->specialRequirements = $specialRequirements;
    }
}
