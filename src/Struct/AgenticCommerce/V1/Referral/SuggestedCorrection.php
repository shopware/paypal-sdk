<?php declare(strict_types=1);
/*
 * (c) shopware AG <info@shopware.com>
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Shopware\PayPalSDK\Struct\AgenticCommerce\V1\Referral;

use OpenApi\Attributes as OA;
use Shopware\PayPalSDK\Struct\Struct;

/**
 * @experimental
 */
#[OA\Schema(
    schema: 'paypal_agentic_commerce_v1_referral_suggested_correction',
    required: ['postal_code', 'address_line_1', 'admin_area_2']
)]
class SuggestedCorrection extends Struct
{
    #[OA\Property(property: 'postal_code', type: 'string')]
    protected string $postalCode;

    #[OA\Property(property: 'address_line_1', type: 'string')]
    protected string $addressLine1;

    #[OA\Property(property: 'admin_area_2', type: 'string')]
    protected string $adminArea2;

    public function getPostalCode(): string
    {
        return $this->postalCode;
    }

    public function setPostalCode(string $postalCode): void
    {
        $this->postalCode = $postalCode;
    }

    public function getAddressLine1(): string
    {
        return $this->addressLine1;
    }

    public function setAddressLine1(string $addressLine1): void
    {
        $this->addressLine1 = $addressLine1;
    }

    public function getAdminArea2(): string
    {
        return $this->adminArea2;
    }

    public function setAdminArea2(string $adminArea2): void
    {
        $this->adminArea2 = $adminArea2;
    }
}
