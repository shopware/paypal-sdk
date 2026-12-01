<?php declare(strict_types=1);
/*
 * (c) shopware AG <info@shopware.com>
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Shopware\PayPalSDK\Struct\V2\Order\PurchaseUnit\Payments;

use OpenApi\Attributes as OA;
use Shopware\PayPalSDK\Struct\V2\Order\PurchaseUnit\Payments\Refund\SellerPayableBreakdown;

#[OA\Schema(
    schema: 'paypal_v2_order_purchase_unit_payments_refund',
    required: ['status', 'id', 'seller_payable_breakdown']
)]
class Refund extends Payment
{
    #[OA\Property(property: 'invoice_id', type: 'string', maxLength: self::MAX_LENGTH_INVOICE_ID, minLength: 1)]
    protected ?string $invoiceId = null;

    #[OA\Property(property: 'note_to_payer', type: 'string', maxLength: self::MAX_LENGTH_NOTE_TO_PAYER, minLength: 1)]
    protected ?string $noteToPayer = null;

    #[OA\Property(property: 'seller_payable_breakdown', readOnly: true, ref: SellerPayableBreakdown::class)]
    protected SellerPayableBreakdown $sellerPayableBreakdown;

    public function getInvoiceId(): ?string
    {
        return $this->invoiceId;
    }

    /**
     * @throws \LengthException if given parameter is too long
     */
    public function setInvoiceId(?string $invoiceId): void
    {
        if ($invoiceId !== null && \mb_strlen($invoiceId) > self::MAX_LENGTH_INVOICE_ID) {
            throw new \LengthException(
                \sprintf('%s::$invoiceId must not be longer than %s characters', self::class, self::MAX_LENGTH_INVOICE_ID)
            );
        }

        $this->invoiceId = $invoiceId;
    }

    public function getNoteToPayer(): ?string
    {
        return $this->noteToPayer;
    }

    /**
     * @throws \LengthException if given parameter is too long
     */
    public function setNoteToPayer(?string $noteToPayer): void
    {
        if ($noteToPayer !== null && \mb_strlen($noteToPayer) > self::MAX_LENGTH_NOTE_TO_PAYER) {
            throw new \LengthException(
                \sprintf('%s::$invoiceId must not be longer than %s characters', self::class, self::MAX_LENGTH_NOTE_TO_PAYER)
            );
        }

        $this->noteToPayer = $noteToPayer;
    }

    public function getSellerPayableBreakdown(): SellerPayableBreakdown
    {
        return $this->sellerPayableBreakdown;
    }

    public function setSellerPayableBreakdown(SellerPayableBreakdown $sellerPayableBreakdown): void
    {
        $this->sellerPayableBreakdown = $sellerPayableBreakdown;
    }
}
