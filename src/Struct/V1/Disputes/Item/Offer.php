<?php declare(strict_types=1);
/*
 * (c) shopware AG <info@shopware.com>
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Shopware\PayPalSDK\Struct\V1\Disputes\Item;

use OpenApi\Attributes as OA;
use Shopware\PayPalSDK\Struct\Pattern;
use Shopware\PayPalSDK\Struct\Struct;
use Shopware\PayPalSDK\Struct\V1\Common\Money;
use Shopware\PayPalSDK\Struct\V1\Disputes\Item\Offer\History;
use Shopware\PayPalSDK\Struct\V1\Disputes\Item\Offer\HistoryCollection;

#[OA\Schema(
    schema: 'paypal_v1_disputes_item_offer',
    required: ['buyer_requested_amount']
)]
class Offer extends Struct
{
    #[OA\Property(property: 'buyer_requested_amount', ref: Money::class)]
    protected Money $buyerRequestedAmount;

    #[OA\Property(property: 'seller_offered_amount', ref: Money::class)]
    protected ?Money $sellerOfferedAmount = null;

    #[OA\Property(property: 'offer_type', type: 'string', minLength: 1, maxLength: 255, pattern: Pattern::UPPER_ALNUM_UNDERSCORE)]
    protected ?string $offerType = null;

    #[OA\Property(property: 'history', type: 'array', items: new OA\Items(ref: History::class), minItems: 1, maxItems: 1000)]
    protected ?HistoryCollection $history = null;

    public function getBuyerRequestedAmount(): Money
    {
        return $this->buyerRequestedAmount;
    }

    public function setBuyerRequestedAmount(Money $buyerRequestedAmount): void
    {
        $this->buyerRequestedAmount = $buyerRequestedAmount;
    }

    public function getSellerOfferedAmount(): ?Money
    {
        return $this->sellerOfferedAmount;
    }

    public function setSellerOfferedAmount(?Money $sellerOfferedAmount): void
    {
        $this->sellerOfferedAmount = $sellerOfferedAmount;
    }

    public function getOfferType(): ?string
    {
        return $this->offerType;
    }

    public function setOfferType(?string $offerType): void
    {
        $this->offerType = $offerType;
    }

    public function getHistory(): HistoryCollection
    {
        return $this->history ??= new HistoryCollection();
    }

    public function setHistory(?HistoryCollection $history): void
    {
        $this->history = $history;
    }
}
