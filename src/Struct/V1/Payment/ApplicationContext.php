<?php declare(strict_types=1);
/*
 * (c) shopware AG <info@shopware.com>
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Shopware\PayPalSDK\Struct\V1\Payment;

use OpenApi\Attributes as OA;
use Shopware\PayPalSDK\Struct\Struct;

#[OA\Schema(schema: 'paypal_v1_payment_application_context', required: ['brand_name', 'locale', 'landing_page'])]
class ApplicationContext extends Struct
{
    public const string LANDING_PAGE_TYPE_LOGIN = 'Login';
    public const string LANDING_PAGE_TYPE_BILLING = 'Billing';
    public const array LANDING_PAGE_TYPES = [
        self::LANDING_PAGE_TYPE_LOGIN,
        self::LANDING_PAGE_TYPE_BILLING,
    ];

    public const string USER_ACTION_TYPE_COMMIT = 'commit';
    public const string USER_ACTION_TYPE_CONTINUE = 'continue';

    #[OA\Property(property: 'brand_name', type: 'string')]
    protected string $brandName;

    #[OA\Property(property: 'locale', type: 'string')]
    protected string $locale;

    #[OA\Property(property: 'landing_page', type: 'string', enum: self::LANDING_PAGE_TYPES)]
    protected string $landingPage;

    #[OA\Property(property: 'shipping_preference', type: 'string')]
    protected ?string $shippingPreference = null;

    #[OA\Property(property: 'user_action', type: 'string')]
    protected ?string $userAction = null;

    public function getBrandName(): string
    {
        return $this->brandName;
    }

    public function setBrandName(string $brandName): void
    {
        $this->brandName = $brandName;
    }

    public function getLocale(): string
    {
        return $this->locale;
    }

    public function setLocale(string $locale): void
    {
        $this->locale = $locale;
    }

    public function getLandingPage(): string
    {
        return $this->landingPage;
    }

    public function setLandingPage(string $landingPage): void
    {
        $this->landingPage = $landingPage;
    }

    public function getShippingPreference(): ?string
    {
        return $this->shippingPreference;
    }

    public function setShippingPreference(?string $shippingPreference): void
    {
        $this->shippingPreference = $shippingPreference;
    }

    public function getUserAction(): ?string
    {
        return $this->userAction;
    }

    public function setUserAction(?string $userAction): void
    {
        $this->userAction = $userAction;
    }
}
