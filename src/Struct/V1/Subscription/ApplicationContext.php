<?php declare(strict_types=1);
/*
 * (c) shopware AG <info@shopware.com>
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Shopware\PayPalSDK\Struct\V1\Subscription;

use OpenApi\Attributes as OA;
use Shopware\PayPalSDK\Struct\Struct;

/**
 * @experimental
 */
#[OA\Schema(
    schema: 'paypal_v1_subscription_application_context',
    required: ['brand_name', 'locale', 'return_url', 'cancel_url']
)]
class ApplicationContext extends Struct
{
    public const string USER_ACTION_TYPE_SUBSCRIBE_NOW = 'SUBSCRIBE_NOW';
    public const string USER_ACTION_TYPE_CONTINUE = 'CONTINUE';

    #[OA\Property(property: 'user_action', type: 'string')]
    protected ?string $userAction = null;

    #[OA\Property(property: 'brand_name', type: 'string')]
    protected string $brandName;

    #[OA\Property(property: 'locale', type: 'string')]
    protected string $locale;

    #[OA\Property(property: 'shipping_preference', type: 'string')]
    protected ?string $shippingPreference = null;

    #[OA\Property(property: 'return_url', type: 'string')]
    protected string $returnUrl;

    #[OA\Property(property: 'cancel_url', type: 'string')]
    protected string $cancelUrl;

    public function getUserAction(): ?string
    {
        return $this->userAction;
    }

    public function setUserAction(?string $userAction): void
    {
        $this->userAction = $userAction;
    }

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

    public function getShippingPreference(): ?string
    {
        return $this->shippingPreference;
    }

    public function setShippingPreference(?string $shippingPreference): void
    {
        $this->shippingPreference = $shippingPreference;
    }

    public function getReturnUrl(): string
    {
        return $this->returnUrl;
    }

    public function setReturnUrl(string $returnUrl): void
    {
        $this->returnUrl = $returnUrl;
    }

    public function getCancelUrl(): string
    {
        return $this->cancelUrl;
    }

    public function setCancelUrl(string $cancelUrl): void
    {
        $this->cancelUrl = $cancelUrl;
    }
}
