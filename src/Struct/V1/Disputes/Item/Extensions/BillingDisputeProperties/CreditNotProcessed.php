<?php declare(strict_types=1);
/*
 * (c) shopware AG <info@shopware.com>
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Shopware\PayPalSDK\Struct\V1\Disputes\Item\Extensions\BillingDisputeProperties;

use OpenApi\Attributes as OA;
use Shopware\PayPalSDK\Struct\Pattern;
use Shopware\PayPalSDK\Struct\Struct;
use Shopware\PayPalSDK\Struct\V1\Common\Money;
use Shopware\PayPalSDK\Struct\V1\Disputes\Common\ProductDetails;
use Shopware\PayPalSDK\Struct\V1\Disputes\Common\ServiceDetails;
use Shopware\PayPalSDK\Struct\V1\Disputes\Item\Extensions\BillingDisputeProperties\Common\AgreedRefundDetails;
use Shopware\PayPalSDK\Struct\V1\Disputes\Item\Extensions\BillingDisputeProperties\Common\CancellationDetails;

#[OA\Schema(
    schema: 'paypal_v1_disputes_item_extensions_billing_dispute_properties_credit_not_processed',
    required: ['issue_type', 'expected_refund', 'cancellation_details', 'agreed_refund_details']
)]
class CreditNotProcessed extends Struct
{
    #[OA\Property(property: 'issue_type', type: 'string', minLength: 1, maxLength: 255, pattern: Pattern::UPPER_ALNUM_UNDERSCORE)]
    protected string $issueType;

    #[OA\Property(property: 'expected_refund', ref: Money::class)]
    protected Money $expectedRefund;

    #[OA\Property(property: 'cancellation_details', ref: CancellationDetails::class)]
    protected CancellationDetails $cancellationDetails;

    #[OA\Property(property: 'product_details', ref: ProductDetails::class)]
    protected ?ProductDetails $productDetails = null;

    #[OA\Property(property: 'service_details', ref: ServiceDetails::class)]
    protected ?ServiceDetails $serviceDetails = null;

    #[OA\Property(property: 'agreed_refund_details', ref: AgreedRefundDetails::class)]
    protected AgreedRefundDetails $agreedRefundDetails;

    public function getIssueType(): string
    {
        return $this->issueType;
    }

    public function setIssueType(string $issueType): void
    {
        $this->issueType = $issueType;
    }

    public function getExpectedRefund(): Money
    {
        return $this->expectedRefund;
    }

    public function setExpectedRefund(Money $expectedRefund): void
    {
        $this->expectedRefund = $expectedRefund;
    }

    public function getCancellationDetails(): CancellationDetails
    {
        return $this->cancellationDetails;
    }

    public function setCancellationDetails(CancellationDetails $cancellationDetails): void
    {
        $this->cancellationDetails = $cancellationDetails;
    }

    public function getProductDetails(): ?ProductDetails
    {
        return $this->productDetails;
    }

    public function setProductDetails(?ProductDetails $productDetails): void
    {
        $this->productDetails = $productDetails;
    }

    public function getServiceDetails(): ?ServiceDetails
    {
        return $this->serviceDetails;
    }

    public function setServiceDetails(?ServiceDetails $serviceDetails): void
    {
        $this->serviceDetails = $serviceDetails;
    }

    public function getAgreedRefundDetails(): AgreedRefundDetails
    {
        return $this->agreedRefundDetails;
    }

    public function setAgreedRefundDetails(AgreedRefundDetails $agreedRefundDetails): void
    {
        $this->agreedRefundDetails = $agreedRefundDetails;
    }
}
