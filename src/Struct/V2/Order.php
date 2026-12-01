<?php declare(strict_types=1);
/*
 * (c) shopware AG <info@shopware.com>
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Shopware\PayPalSDK\Struct\V2;

use OpenApi\Attributes as OA;
use Shopware\PayPalSDK\Struct\ConstantsV2;
use Shopware\PayPalSDK\Struct\Pattern;
use Shopware\PayPalSDK\Struct\Struct;
use Shopware\PayPalSDK\Struct\V2\Common\Link;
use Shopware\PayPalSDK\Struct\V2\Common\LinkCollection;
use Shopware\PayPalSDK\Struct\V2\Order\ApplicationContext;
use Shopware\PayPalSDK\Struct\V2\Order\Payer;
use Shopware\PayPalSDK\Struct\V2\Order\PaymentSource;
use Shopware\PayPalSDK\Struct\V2\Order\PurchaseUnit;
use Shopware\PayPalSDK\Struct\V2\Order\PurchaseUnitCollection;

#[OA\Schema(schema: 'paypal_v2_order', required: ['id'])]
class Order extends Struct
{
    public const string PROCESSING_INSTRUCTION_COMPLETE_ON_APPROVAL = 'ORDER_COMPLETE_ON_PAYMENT_APPROVAL';

    #[OA\Property(property: 'create_time', type: 'string', minLength: 20, maxLength: 64, pattern: Pattern::DATE_TIME)]
    protected ?string $createTime = null;

    #[OA\Property(property: 'update_time', type: 'string', minLength: 20, maxLength: 64, pattern: Pattern::DATE_TIME)]
    protected ?string $updateTime = null;

    #[OA\Property(property: 'id', readOnly: true, type: 'string')]
    protected string $id;

    #[OA\Property(property: 'intent', type: 'string', enum: [ConstantsV2::INTENT_CAPTURE, ConstantsV2::INTENT_AUTHORIZE])]
    protected ?string $intent = null;

    #[OA\Property(property: 'payer', ref: Payer::class)]
    protected ?Payer $payer = null;

    #[OA\Property(property: 'purchase_units', type: 'array', items: new OA\Items(ref: PurchaseUnit::class), minItems: 1, maxItems: 10)]
    protected ?PurchaseUnitCollection $purchaseUnits = null;

    #[OA\Property(property: 'application_context', ref: ApplicationContext::class)]
    protected ?ApplicationContext $applicationContext = null;

    #[OA\Property(property: 'payment_source', ref: PaymentSource::class)]
    protected ?PaymentSource $paymentSource = null;

    #[OA\Property(property: 'status', type: 'string')]
    protected ?string $status = null;

    #[OA\Property(property: 'processing_instruction', type: 'string')]
    protected ?string $processingInstruction = null;

    #[OA\Property(property: 'links', type: 'array', items: new OA\Items(ref: Link::class))]
    protected ?LinkCollection $links = null;

    public function getCreateTime(): ?string
    {
        return $this->createTime;
    }

    public function setCreateTime(?string $createTime): void
    {
        $this->createTime = $createTime;
    }

    public function getUpdateTime(): ?string
    {
        return $this->updateTime;
    }

    public function setUpdateTime(?string $updateTime): void
    {
        $this->updateTime = $updateTime;
    }

    public function getId(): string
    {
        return $this->id;
    }

    public function setId(string $id): void
    {
        $this->id = $id;
    }

    public function getIntent(): ?string
    {
        return $this->intent;
    }

    public function setIntent(?string $intent): void
    {
        $this->intent = $intent;
    }

    public function getPayer(): ?Payer
    {
        return $this->payer;
    }

    public function setPayer(?Payer $payer): void
    {
        $this->payer = $payer;
    }

    public function getPurchaseUnits(): PurchaseUnitCollection
    {
        return $this->purchaseUnits ??= new PurchaseUnitCollection();
    }

    public function setPurchaseUnits(?PurchaseUnitCollection $purchaseUnits): void
    {
        $this->purchaseUnits = $purchaseUnits;
    }

    public function getApplicationContext(): ?ApplicationContext
    {
        return $this->applicationContext;
    }

    public function setApplicationContext(?ApplicationContext $applicationContext): void
    {
        $this->applicationContext = $applicationContext;
    }

    public function getPaymentSource(): ?PaymentSource
    {
        return $this->paymentSource;
    }

    public function setPaymentSource(?PaymentSource $paymentSource): void
    {
        $this->paymentSource = $paymentSource;
    }

    public function getStatus(): ?string
    {
        return $this->status;
    }

    public function setStatus(?string $status): void
    {
        $this->status = $status;
    }

    public function getProcessingInstruction(): ?string
    {
        return $this->processingInstruction;
    }

    public function setProcessingInstruction(?string $processingInstruction): void
    {
        $this->processingInstruction = $processingInstruction;
    }

    public function getLinks(): LinkCollection
    {
        return $this->links ??= new LinkCollection();
    }

    public function setLinks(?LinkCollection $links): void
    {
        $this->links = $links;
    }
}
