<?php declare(strict_types=1);
/*
 * (c) shopware AG <info@shopware.com>
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Shopware\PayPalSDK\Struct\V1\Reporting\Transactions;

use OpenApi\Attributes as OA;
use Shopware\PayPalSDK\Struct\Pattern;
use Shopware\PayPalSDK\Struct\Struct;

#[OA\Schema(schema: 'paypal_v1_reporting_transactions_cart_info')]
class CartInfo extends Struct
{
    #[OA\Property(property: 'item_details', type: 'array', items: new OA\Items(ref: ItemDetail::class), minItems: 1)]
    protected ?ItemDetailCollection $itemDetails = null;

    #[OA\Property(property: 'tax_inclusive', type: 'boolean')]
    protected ?bool $taxInclusive = null;

    #[OA\Property(property: 'paypal_invoice_id', type: 'string', minLength: 1, maxLength: 127, pattern: Pattern::TEXT)]
    protected ?string $paypalInvoiceId = null;

    public function getItemDetails(): ItemDetailCollection
    {
        return $this->itemDetails ??= new ItemDetailCollection();
    }

    public function setItemDetails(?ItemDetailCollection $itemDetails): void
    {
        $this->itemDetails = $itemDetails;
    }

    public function isTaxInclusive(): ?bool
    {
        return $this->taxInclusive;
    }

    public function setTaxInclusive(?bool $taxInclusive): void
    {
        $this->taxInclusive = $taxInclusive;
    }

    public function getPaypalInvoiceId(): ?string
    {
        return $this->paypalInvoiceId;
    }

    public function setPaypalInvoiceId(?string $paypalInvoiceId): void
    {
        $this->paypalInvoiceId = $paypalInvoiceId;
    }
}
