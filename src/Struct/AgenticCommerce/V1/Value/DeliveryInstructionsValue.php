<?php declare(strict_types=1);
/*
 * (c) shopware AG <info@shopware.com>
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Shopware\PayPalSDK\Struct\AgenticCommerce\V1\Value;

use OpenApi\Attributes as OA;
use Shopware\PayPalSDK\Contract\Struct\AgenticCommerce\V1\Value\ValueInterface;
use Shopware\PayPalSDK\Struct\Struct;

/**
 * @experimental
 */
#[OA\Schema(
    schema: 'paypal_agentic_commerce_v1_value_delivery_instructions_value',
    required: ['instructions']
)]
class DeliveryInstructionsValue extends Struct implements ValueInterface
{
    /**
     * Special delivery instructions
     */
    #[OA\Property(
        property: 'instructions',
        type: 'string',
        maxLength: 200,
    )]
    protected string $instructions;

    /**
     * Building or gate access code
     */
    #[OA\Property(property: 'access_code', type: 'string')]
    protected ?string $accessCode = null;

    /**
     * Contact phone for delivery
     */
    #[OA\Property(property: 'contact_phone', type: 'string')]
    protected ?string $contactPhone = null;

    public function getInstructions(): string
    {
        return $this->instructions;
    }

    public function setInstructions(string $instructions): void
    {
        $this->instructions = $instructions;
    }

    public function getAccessCode(): ?string
    {
        return $this->accessCode;
    }

    public function setAccessCode(?string $accessCode): void
    {
        $this->accessCode = $accessCode;
    }

    public function getContactPhone(): ?string
    {
        return $this->contactPhone;
    }

    public function setContactPhone(?string $contactPhone): void
    {
        $this->contactPhone = $contactPhone;
    }
}
