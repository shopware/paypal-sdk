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
    schema: 'paypal_agentic_commerce_v1_value_gift_message_value',
    required: ['message']
)]
class GiftMessageValue extends Struct implements ValueInterface
{
    /**
     * Personal message for the recipient
     */
    #[OA\Property(
        property: 'message',
        type: 'string',
        maxLength: 500,
    )]
    protected string $message;

    /**
     * Name of the person sending the gift
     */
    #[OA\Property(property: 'sender_name', type: 'string')]
    protected ?string $senderName = null;

    public function getMessage(): string
    {
        return $this->message;
    }

    public function setMessage(string $message): void
    {
        $this->message = $message;
    }

    public function getSenderName(): ?string
    {
        return $this->senderName;
    }

    public function setSenderName(?string $senderName): void
    {
        $this->senderName = $senderName;
    }
}
