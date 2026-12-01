<?php declare(strict_types=1);
/*
 * (c) shopware AG <info@shopware.com>
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Shopware\PayPalSDK\Struct\AgenticCommerce\V1;

use OpenApi\Attributes as OA;
use Shopware\PayPalSDK\Struct\Struct;

/**
 * @experimental
 */
#[OA\Schema(
    schema: 'paypal_agentic_commerce_v1_error',
    required: ['name', 'message']
)]
class Error extends Struct
{
    /**
     * Error name/type
     */
    #[OA\Property(property: 'name', type: 'string')]
    protected string $name;

    /**
     * Error description
     */
    #[OA\Property(property: 'message', type: 'string')]
    protected string $message;

    /**
     * Unique error identifier for support
     */
    #[OA\Property(property: 'debug_id', type: 'string')]
    protected ?string $debugId = null;

    /**
     * Detailed error information
     */
    #[OA\Property(property: 'details', type: 'array', items: new OA\Items(ref: AgentErrorDetail::class))]
    protected ?AgentErrorDetailCollection $details = null;

    public function getName(): string
    {
        return $this->name;
    }

    public function setName(string $name): void
    {
        $this->name = $name;
    }

    public function getMessage(): string
    {
        return $this->message;
    }

    public function setMessage(string $message): void
    {
        $this->message = $message;
    }

    public function getDebugId(): ?string
    {
        return $this->debugId;
    }

    public function setDebugId(?string $debugId): void
    {
        $this->debugId = $debugId;
    }

    public function getDetails(): AgentErrorDetailCollection
    {
        return $this->details ??= new AgentErrorDetailCollection();
    }

    public function setDetails(?AgentErrorDetailCollection $details): void
    {
        $this->details = $details;
    }
}
