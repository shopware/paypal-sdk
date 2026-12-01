<?php declare(strict_types=1);
/*
 * (c) shopware AG <info@shopware.com>
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Shopware\PayPalSDK\Struct\V1;

use OpenApi\Attributes as OA;
use Shopware\PayPalSDK\Struct\ConstantsV1;
use Shopware\PayPalSDK\Struct\Struct;
use Shopware\PayPalSDK\Struct\V1\Common\Link;
use Shopware\PayPalSDK\Struct\V1\Common\LinkCollection;
use Shopware\PayPalSDK\Struct\V1\Payment\ApplicationContext;
use Shopware\PayPalSDK\Struct\V1\Payment\Payer;
use Shopware\PayPalSDK\Struct\V1\Payment\PaymentInstruction;
use Shopware\PayPalSDK\Struct\V1\Payment\RedirectUrls;
use Shopware\PayPalSDK\Struct\V1\Payment\TransactionCollection;

#[OA\Schema(
    schema: 'paypal_v1_payment',
    required: ['id', 'intent', 'state', 'payer', 'create_time', 'update_time']
)]
class Payment extends Struct
{
    #[OA\Property(property: 'id', type: 'string')]
    protected string $id;

    #[OA\Property(property: 'intent', type: 'string', enum: [ConstantsV1::INTENT_SALE, ConstantsV1::INTENT_AUTHORIZE, ConstantsV1::INTENT_ORDER])]
    protected string $intent;

    #[OA\Property(property: 'state', type: 'string')]
    protected string $state;

    #[OA\Property(property: 'cart', type: 'string')]
    protected ?string $cart = null;

    #[OA\Property(property: 'payer', ref: Payer::class)]
    protected Payer $payer;

    #[OA\Property(property: 'transactions', type: 'array', items: new OA\Items(ref: Payment\Transaction::class))]
    protected ?TransactionCollection $transactions = null;

    #[OA\Property(property: 'create_time', type: 'string')]
    protected string $createTime;

    #[OA\Property(property: 'update_time', type: 'string')]
    protected string $updateTime;

    #[OA\Property(property: 'links', type: 'array', items: new OA\Items(ref: Link::class))]
    protected ?LinkCollection $links = null;

    #[OA\Property(property: 'redirect_urls', ref: RedirectUrls::class)]
    protected ?RedirectUrls $redirectUrls = null;

    #[OA\Property(property: 'application_context', ref: ApplicationContext::class)]
    protected ?ApplicationContext $applicationContext = null;

    #[OA\Property(property: 'payment_instruction', ref: PaymentInstruction::class)]
    protected ?PaymentInstruction $paymentInstruction = null;

    public function getId(): string
    {
        return $this->id;
    }

    public function setId(string $id): void
    {
        $this->id = $id;
    }

    public function getIntent(): string
    {
        return $this->intent;
    }

    public function setIntent(string $intent): void
    {
        $this->intent = $intent;
    }

    public function getState(): string
    {
        return $this->state;
    }

    public function setState(string $state): void
    {
        $this->state = $state;
    }

    public function getCart(): ?string
    {
        return $this->cart;
    }

    public function setCart(?string $cart): void
    {
        $this->cart = $cart;
    }

    public function getPayer(): Payer
    {
        return $this->payer;
    }

    public function setPayer(Payer $payer): void
    {
        $this->payer = $payer;
    }

    public function getTransactions(): TransactionCollection
    {
        return $this->transactions ??= new TransactionCollection();
    }

    public function setTransactions(?TransactionCollection $transactions): void
    {
        $this->transactions = $transactions;
    }

    public function getCreateTime(): string
    {
        return $this->createTime;
    }

    public function setCreateTime(string $createTime): void
    {
        $this->createTime = $createTime;
    }

    public function getUpdateTime(): string
    {
        return $this->updateTime;
    }

    public function setUpdateTime(string $updateTime): void
    {
        $this->updateTime = $updateTime;
    }

    public function getLinks(): LinkCollection
    {
        return $this->links ??= new LinkCollection();
    }

    public function setLinks(?LinkCollection $links): void
    {
        $this->links = $links;
    }

    public function getRedirectUrls(): ?RedirectUrls
    {
        return $this->redirectUrls;
    }

    public function setRedirectUrls(?RedirectUrls $redirectUrls): void
    {
        $this->redirectUrls = $redirectUrls;
    }

    public function getApplicationContext(): ?ApplicationContext
    {
        return $this->applicationContext;
    }

    public function setApplicationContext(?ApplicationContext $applicationContext): void
    {
        $this->applicationContext = $applicationContext;
    }

    public function getPaymentInstruction(): ?PaymentInstruction
    {
        return $this->paymentInstruction;
    }

    public function setPaymentInstruction(?PaymentInstruction $paymentInstruction): void
    {
        $this->paymentInstruction = $paymentInstruction;
    }

    public function jsonSerialize(): array
    {
        $data = parent::jsonSerialize();

        unset($data['payment_instruction']);

        return $data;
    }
}
