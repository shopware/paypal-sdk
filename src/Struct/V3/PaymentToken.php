<?php declare(strict_types=1);
/*
 * (c) shopware AG <info@shopware.com>
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Shopware\PayPalSDK\Struct\V3;

use OpenApi\Attributes as OA;
use Shopware\PayPalSDK\Struct\Pattern;
use Shopware\PayPalSDK\Struct\Struct;
use Shopware\PayPalSDK\Struct\V2\Common\Link;
use Shopware\PayPalSDK\Struct\V2\Common\LinkCollection;
use Shopware\PayPalSDK\Struct\V2\Order\PaymentSource;
use Shopware\PayPalSDK\Struct\V2\Order\PaymentSource\Common\Attributes\Customer;
use Shopware\PayPalSDK\Struct\V3\PaymentToken\Metadata;

#[OA\Schema(schema: 'paypal_v3_payment_token', required: ['id', 'status', 'payment_source'])]
class PaymentToken extends Struct
{
    #[OA\Property(property: 'id', type: 'string', minLength: 1, maxLength: 36, pattern: Pattern::ALNUM_UNDERSCORE_HYPHEN)]
    protected string $id;

    #[OA\Property(property: 'status', type: 'string')]
    protected string $status;

    #[OA\Property(property: 'customer', ref: Customer::class)]
    protected ?Customer $customer = null;

    #[OA\Property(property: 'payment_source', ref: PaymentSource::class)]
    protected PaymentSource $paymentSource;

    #[OA\Property(property: 'links', type: 'array', items: new OA\Items(ref: Link::class), minItems: 1, maxItems: 32)]
    protected ?LinkCollection $links = null;

    #[OA\Property(property: 'metadata', ref: Metadata::class)]
    protected ?Metadata $metadata = null;

    public function getId(): string
    {
        return $this->id;
    }

    public function setId(string $id): void
    {
        $this->id = $id;
    }

    public function getStatus(): string
    {
        return $this->status;
    }

    public function setStatus(string $status): void
    {
        $this->status = $status;
    }

    public function getCustomer(): ?Customer
    {
        return $this->customer;
    }

    public function setCustomer(?Customer $customer): void
    {
        $this->customer = $customer;
    }

    public function getPaymentSource(): PaymentSource
    {
        return $this->paymentSource;
    }

    public function setPaymentSource(PaymentSource $paymentSource): void
    {
        $this->paymentSource = $paymentSource;
    }

    public function getLinks(): LinkCollection
    {
        return $this->links ??= new LinkCollection();
    }

    public function setLinks(?LinkCollection $links): void
    {
        $this->links = $links;
    }

    public function getMetadata(): ?Metadata
    {
        return $this->metadata;
    }

    public function setMetadata(?Metadata $metadata): void
    {
        $this->metadata = $metadata;
    }
}
