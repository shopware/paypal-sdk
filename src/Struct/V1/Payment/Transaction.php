<?php declare(strict_types=1);
/*
 * (c) shopware AG <info@shopware.com>
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Shopware\PayPalSDK\Struct\V1\Payment;

use OpenApi\Attributes as OA;
use Shopware\PayPalSDK\Struct\Struct;
use Shopware\PayPalSDK\Struct\V1\Common\Amount;
use Shopware\PayPalSDK\Struct\V1\Payment\Transaction\ItemList;
use Shopware\PayPalSDK\Struct\V1\Payment\Transaction\Payee;
use Shopware\PayPalSDK\Struct\V1\Payment\Transaction\RelatedResource;
use Shopware\PayPalSDK\Struct\V1\Payment\Transaction\RelatedResourceCollection;

#[OA\Schema(
    schema: 'paypal_v1_payment_transaction',
    required: ['amount', 'payee']
)]
class Transaction extends Struct
{
    #[OA\Property(property: 'amount', ref: Amount::class)]
    protected Amount $amount;

    #[OA\Property(property: 'payee', ref: Payee::class)]
    protected Payee $payee;

    #[OA\Property(property: 'item_list', ref: ItemList::class)]
    protected ?ItemList $itemList = null;

    #[OA\Property(property: 'related_resources', type: 'array', items: new OA\Items(ref: RelatedResource::class))]
    protected ?RelatedResourceCollection $relatedResources = null;

    #[OA\Property(property: 'invoice_number', type: 'string')]
    protected ?string $invoiceNumber = null;

    #[OA\Property(property: 'soft_descriptor', type: 'string')]
    protected ?string $softDescriptor = null;

    #[OA\Property(property: 'description', type: 'string')]
    protected ?string $description = null;

    #[OA\Property(property: 'custom', type: 'string')]
    protected ?string $custom = null;

    public function getAmount(): Amount
    {
        return $this->amount;
    }

    public function setAmount(Amount $amount): void
    {
        $this->amount = $amount;
    }

    public function getPayee(): Payee
    {
        return $this->payee;
    }

    public function setPayee(Payee $payee): void
    {
        $this->payee = $payee;
    }

    public function getItemList(): ?ItemList
    {
        return $this->itemList;
    }

    public function setItemList(?ItemList $itemList): void
    {
        $this->itemList = $itemList;
    }

    public function getRelatedResources(): RelatedResourceCollection
    {
        return $this->relatedResources ??= new RelatedResourceCollection();
    }

    public function setRelatedResources(?RelatedResourceCollection $relatedResources): void
    {
        $this->relatedResources = $relatedResources;
    }

    public function getInvoiceNumber(): ?string
    {
        return $this->invoiceNumber;
    }

    public function setInvoiceNumber(?string $invoiceNumber): void
    {
        $this->invoiceNumber = $invoiceNumber;
    }

    public function getSoftDescriptor(): ?string
    {
        return $this->softDescriptor;
    }

    public function setSoftDescriptor(?string $softDescriptor): void
    {
        $this->softDescriptor = $softDescriptor;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(?string $description): void
    {
        $this->description = $description;
    }

    public function getCustom(): ?string
    {
        return $this->custom;
    }

    public function setCustom(?string $custom): void
    {
        $this->custom = $custom;
    }
}
