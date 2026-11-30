<?php declare(strict_types=1);
/*
 * (c) shopware AG <info@shopware.com>
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Shopware\PayPalSDK\Struct\V1\Disputes\Item\Extensions;

use OpenApi\Attributes as OA;
use Shopware\PayPalSDK\Struct\Pattern;
use Shopware\PayPalSDK\Struct\Struct;
use Shopware\PayPalSDK\Struct\V1\Disputes\Common\ProductDetails;
use Shopware\PayPalSDK\Struct\V1\Disputes\Common\ServiceDetails;

#[OA\Schema(
    schema: 'paypal_v1_disputes_item_extensions_merchandize_dispute_properties',
    required: ['issue_type']
)]
class MerchandizeDisputeProperties extends Struct
{
    #[OA\Property(property: 'issue_type', type: 'string', minLength: 1, maxLength: 255, pattern: Pattern::UPPER_ALNUM_UNDERSCORE)]
    protected string $issueType;

    #[OA\Property(property: 'product_details', ref: ProductDetails::class)]
    protected ?ProductDetails $productDetails = null;

    #[OA\Property(property: 'service_details', ref: ServiceDetails::class)]
    protected ?ServiceDetails $serviceDetails = null;

    public function getIssueType(): string
    {
        return $this->issueType;
    }

    public function setIssueType(string $issueType): void
    {
        $this->issueType = $issueType;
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
}
