<?php declare(strict_types=1);
/*
 * (c) shopware AG <info@shopware.com>
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Shopware\PayPalSDK\Struct\AgenticCommerce\V1;

use OpenApi\Attributes as OA;
use Shopware\PayPalSDK\Struct\AgenticCommerce\V1\Referral\Recipient;
use Shopware\PayPalSDK\Struct\Pattern;
use Shopware\PayPalSDK\Struct\Struct;

/**
 * @experimental
 */
#[OA\Schema(schema: 'paypal_agentic_commerce_v1_gift_options')]
class GiftOptions extends Struct
{
    /**
     * Whether this is a gift
     */
    #[OA\Property(property: 'is_gift', type: 'boolean')]
    protected ?bool $isGift = null;

    /**
     * Gift recipient information
     */
    #[OA\Property(property: 'recipient', ref: Recipient::class)]
    protected ?Recipient $recipient = null;

    /**
     * Scheduled delivery date in RFC3339 format. Seconds are required while fractional seconds are optional.
     *
     * example: 2024-12-25T09:00:00Z
     */
    #[OA\Property(
        property: 'delivery_date',
        type: 'string',
        maxLength: 64,
        minLength: 20,
        pattern: Pattern::DATE_TIME
    )]
    protected ?string $deliveryDate = null;

    /**
     * Name of gift sender
     */
    #[OA\Property(property: 'sender_name', type: 'string')]
    protected ?string $senderName = null;

    /**
     * Personal message (max 500 characters)
     */
    #[OA\Property(
        property: 'gift_message',
        type: 'string',
        maxLength: 500,
    )]
    protected ?string $giftMessage = null;

    /**
     * Whether to include gift wrapping
     */
    #[OA\Property(property: 'gift_wrap', type: 'boolean')]
    protected ?bool $giftWrap = null;

    public function isGift(): ?bool
    {
        return $this->isGift;
    }

    public function setIsGift(?bool $isGift): void
    {
        $this->isGift = $isGift;
    }

    public function getRecipient(): ?Recipient
    {
        return $this->recipient;
    }

    public function setRecipient(?Recipient $recipient): void
    {
        $this->recipient = $recipient;
    }

    public function getDeliveryDate(): ?string
    {
        return $this->deliveryDate;
    }

    public function setDeliveryDate(?string $deliveryDate): void
    {
        $this->deliveryDate = $deliveryDate;
    }

    public function getSenderName(): ?string
    {
        return $this->senderName;
    }

    public function setSenderName(?string $senderName): void
    {
        $this->senderName = $senderName;
    }

    public function getGiftMessage(): ?string
    {
        return $this->giftMessage;
    }

    public function setGiftMessage(?string $giftMessage): void
    {
        $this->giftMessage = $giftMessage;
    }

    public function isGiftWrap(): ?bool
    {
        return $this->giftWrap;
    }

    public function setGiftWrap(?bool $giftWrap): void
    {
        $this->giftWrap = $giftWrap;
    }
}
