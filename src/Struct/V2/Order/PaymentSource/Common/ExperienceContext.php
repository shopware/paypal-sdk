<?php declare(strict_types=1);
/*
 * (c) shopware AG <info@shopware.com>
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Shopware\PayPalSDK\Struct\V2\Order\PaymentSource\Common;

use OpenApi\Attributes as OA;
use Shopware\PayPalSDK\Struct\Pattern;
use Shopware\PayPalSDK\Struct\Struct;
use Shopware\PayPalSDK\Struct\V2\Order\PaymentSource\Common\Attributes\OrderUpdateCallbackConfig;

#[OA\Schema(schema: 'paypal_v2_order_payment_source_common_experience_context')]
class ExperienceContext extends Struct
{
    public const string LANDING_PAGE_TYPE_LOGIN = 'LOGIN';
    public const string LANDING_PAGE_TYPE_GUEST = 'GUEST_CHECKOUT';
    public const string LANDING_PAGE_TYPE_NO_PREFERENCE = 'NO_PREFERENCE';
    public const array LANDING_PAGE_TYPES = [
        self::LANDING_PAGE_TYPE_LOGIN,
        self::LANDING_PAGE_TYPE_GUEST,
        self::LANDING_PAGE_TYPE_NO_PREFERENCE,
    ];

    public const string SHIPPING_PREFERENCE_SET_PROVIDED_ADDRESS = 'SET_PROVIDED_ADDRESS';
    public const string SHIPPING_PREFERENCE_NO_SHIPPING = 'NO_SHIPPING';
    public const string SHIPPING_PREFERENCE_GET_FROM_FILE = 'GET_FROM_FILE';

    public const string USER_ACTION_CONTINUE = 'CONTINUE';
    public const string USER_ACTION_PAY_NOW = 'PAY_NOW';

    public const string PAYMENT_METHOD_PREFERENCE_UNRESTRICTED = 'UNRESTRICTED';
    public const string PAYMENT_METHOD_PREFERENCE_IMMEDIATE_REQUIRED = 'IMMEDIATE_PAYMENT_REQUIRED';

    public const string ACQUIRING_CHANNEL_ECOMMERCE = 'ECOMMERCE';

    #[OA\Property(property: 'locale', type: 'string', minLength: 2, maxLength: 10, pattern: Pattern::LANGUAGE)]
    protected ?string $locale = null;

    #[OA\Property(property: 'brand_name', type: 'string', minLength: 1, maxLength: 127)]
    protected ?string $brandName = null;

    #[OA\Property(property: 'logo_url', type: 'string')]
    protected ?string $logoUrl = null;

    #[OA\Property(property: 'landing_page', type: 'string', enum: self::LANDING_PAGE_TYPES)]
    protected ?string $landingPage = null;

    #[OA\Property(property: 'shipping_preference', type: 'string', enum: [self::SHIPPING_PREFERENCE_SET_PROVIDED_ADDRESS, self::SHIPPING_PREFERENCE_NO_SHIPPING, self::SHIPPING_PREFERENCE_GET_FROM_FILE])]
    protected ?string $shippingPreference = null;

    #[OA\Property(property: 'user_action', type: 'string', enum: [self::USER_ACTION_CONTINUE, self::USER_ACTION_PAY_NOW])]
    protected ?string $userAction = null;

    #[OA\Property(property: 'return_url', type: 'string', format: 'uri')]
    protected ?string $returnUrl = null;

    #[OA\Property(property: 'cancel_url', type: 'string', format: 'uri')]
    protected ?string $cancelUrl = null;

    #[OA\Property(property: 'acquiring_channel', type: 'string')]
    protected ?string $acquiringChannel = null;

    /**
     * Only: PayPal Wallet
     */
    #[OA\Property(property: 'payment_method_preference', type: 'string', enum: [self::PAYMENT_METHOD_PREFERENCE_UNRESTRICTED, self::PAYMENT_METHOD_PREFERENCE_IMMEDIATE_REQUIRED])]
    protected ?string $paymentMethodPreference = null;

    /**
     * Only: PUI
     *
     * @var string[]
     */
    #[OA\Property(property: 'customer_service_instructions', type: 'array', items: new OA\Items(type: 'string'))]
    protected ?array $customerServiceInstructions = null;

    #[OA\Property(property: 'order_update_callback_config', ref: OrderUpdateCallbackConfig::class)]
    protected ?OrderUpdateCallbackConfig $orderUpdateCallbackConfig = null;

    #[OA\Property(property: 'app_switch_context', ref: AppSwitchContext::class)]
    protected ?AppSwitchContext $appSwitchContext = null;

    /**
     * Only: PayPal Wallet
     */
    #[OA\Property(property: 'preferred_payment_source', ref: PreferredPaymentSource::class)]
    protected ?PreferredPaymentSource $preferredPaymentSource = null;

    public function getLocale(): ?string
    {
        return $this->locale;
    }

    public function setLocale(?string $locale): void
    {
        $this->locale = $locale;
    }

    public function getBrandName(): ?string
    {
        return $this->brandName;
    }

    public function setBrandName(?string $brandName): void
    {
        $this->brandName = $brandName;
    }

    public function getLogoUrl(): ?string
    {
        return $this->logoUrl;
    }

    public function setLogoUrl(?string $logoUrl): void
    {
        $this->logoUrl = $logoUrl;
    }

    public function getLandingPage(): ?string
    {
        return $this->landingPage;
    }

    public function setLandingPage(?string $landingPage): void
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

    public function getReturnUrl(): ?string
    {
        return $this->returnUrl;
    }

    public function setReturnUrl(?string $returnUrl): void
    {
        $this->returnUrl = $returnUrl;
    }

    public function getCancelUrl(): ?string
    {
        return $this->cancelUrl;
    }

    public function setCancelUrl(?string $cancelUrl): void
    {
        $this->cancelUrl = $cancelUrl;
    }

    public function getPaymentMethodPreference(): ?string
    {
        return $this->paymentMethodPreference;
    }

    public function setPaymentMethodPreference(?string $paymentMethodPreference): void
    {
        $this->paymentMethodPreference = $paymentMethodPreference;
    }

    /**
     * @return string[]
     */
    public function getCustomerServiceInstructions(): array
    {
        return $this->customerServiceInstructions ?? [];
    }

    /**
     * @param string[] $customerServiceInstructions
     */
    public function setCustomerServiceInstructions(?array $customerServiceInstructions): void
    {
        $this->customerServiceInstructions = $customerServiceInstructions;
    }

    public function getOrderUpdateCallbackConfig(): ?OrderUpdateCallbackConfig
    {
        return $this->orderUpdateCallbackConfig;
    }

    public function setOrderUpdateCallbackConfig(?OrderUpdateCallbackConfig $orderUpdateCallbackConfig): void
    {
        $this->orderUpdateCallbackConfig = $orderUpdateCallbackConfig;
    }

    public function getAppSwitchContext(): ?AppSwitchContext
    {
        return $this->appSwitchContext;
    }

    public function setAppSwitchContext(?AppSwitchContext $appSwitchContext): void
    {
        $this->appSwitchContext = $appSwitchContext;
    }

    public function getAcquiringChannel(): ?string
    {
        return $this->acquiringChannel;
    }

    public function setAcquiringChannel(?string $acquiringChannel): void
    {
        $this->acquiringChannel = $acquiringChannel;
    }

    public function getPreferredPaymentSource(): ?PreferredPaymentSource
    {
        return $this->preferredPaymentSource;
    }

    public function setPreferredPaymentSource(?PreferredPaymentSource $preferredPaymentSource): void
    {
        $this->preferredPaymentSource = $preferredPaymentSource;
    }
}
