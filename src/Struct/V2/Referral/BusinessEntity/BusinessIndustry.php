<?php declare(strict_types=1);
/*
 * (c) shopware AG <info@shopware.com>
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Shopware\PayPalSDK\Struct\V2\Referral\BusinessEntity;

use OpenApi\Attributes as OA;
use Shopware\PayPalSDK\Struct\Pattern;
use Shopware\PayPalSDK\Struct\Struct;

#[OA\Schema(schema: 'paypal_v2_referral_business_entity_business_industry', required: ['category', 'mcc_code', 'subcategory'])]
class BusinessIndustry extends Struct
{
    #[OA\Property(property: 'category', type: 'string', minLength: 1, maxLength: 20, pattern: Pattern::BUSINESS_INDUSTRY_CODE)]
    protected string $category;

    #[OA\Property(property: 'mcc_code', type: 'string', minLength: 1, maxLength: 20, pattern: Pattern::BUSINESS_INDUSTRY_CODE)]
    protected string $mccCode;

    #[OA\Property(property: 'subcategory', type: 'string', minLength: 1, maxLength: 20, pattern: Pattern::BUSINESS_INDUSTRY_CODE)]
    protected string $subcategory;

    public function getCategory(): string
    {
        return $this->category;
    }

    public function setCategory(string $category): void
    {
        $this->category = $category;
    }

    public function getMccCode(): string
    {
        return $this->mccCode;
    }

    public function setMccCode(string $mccCode): void
    {
        $this->mccCode = $mccCode;
    }

    public function getSubcategory(): string
    {
        return $this->subcategory;
    }

    public function setSubcategory(string $subcategory): void
    {
        $this->subcategory = $subcategory;
    }
}
