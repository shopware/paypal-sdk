<?php declare(strict_types=1);
/*
 * (c) shopware AG <info@shopware.com>
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Shopware\PayPalSDK\Struct\V2\Order\PaymentSource\Card\AuthenticationResult;

use OpenApi\Attributes as OA;
use Shopware\PayPalSDK\Struct\Struct;

#[OA\Schema(
    schema: 'paypal_v2_order_payment_source_card_authentication_result_3d_secure',
    required: ['enrollment_status']
)]
class ThreeDSecure extends Struct
{
    #[OA\Property(property: 'enrollment_status', type: 'string')]
    protected string $enrollmentStatus;

    #[OA\Property(property: 'authentication_status', type: 'string')]
    protected ?string $authenticationStatus = null;

    public function getEnrollmentStatus(): string
    {
        return $this->enrollmentStatus;
    }

    public function setEnrollmentStatus(string $enrollmentStatus): void
    {
        $this->enrollmentStatus = $enrollmentStatus;
    }

    public function getAuthenticationStatus(): ?string
    {
        return $this->authenticationStatus;
    }

    public function setAuthenticationStatus(?string $authenticationStatus): void
    {
        $this->authenticationStatus = $authenticationStatus;
    }
}
