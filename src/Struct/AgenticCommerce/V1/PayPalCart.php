<?php declare(strict_types=1);
/*
 * (c) shopware AG <info@shopware.com>
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Shopware\PayPalSDK\Struct\AgenticCommerce\V1;

use OpenApi\Attributes as OA;
use Shopware\PayPalSDK\Struct\Struct;

/**
 * @experimental
 */
#[OA\Schema(
    schema: 'paypal_agentic_commerce_v1_pay_pal_cart',
    required: ['id', 'status', 'validation_status']
)]
class PayPalCart extends Struct
{
    public const string STATUS__CREATED = 'CREATED';
    public const string STATUS__INCOMPLETE = 'INCOMPLETE';
    public const string STATUS__READY = 'READY';
    public const string STATUS__COMPLETE = 'COMPLETE';

    /**
     * Cart data is complete and valid, ready for checkout
     *
     * All items are available with current pricing
     * Required information is complete (shipping address, customer data)
     * No business rule violations
     * validation_issues array is empty
     * Can proceed directly to checkout
     */
    public const string VALIDATION_STATUS__VALID = 'VALID';

    /**
     * Cart has data issues that prevent checkout
     *
     * Items out of stock, price changes, business rule violations
     * Invalid or incomplete data that needs correction
     * validation_issues array contains specific problems
     * Customer/AI agent must resolve issues before checkout
     */
    public const string VALIDATION_STATUS__INVALID = 'INVALID';

    /**
     * Cart needs more data but is otherwise valid
     *
     * Missing optional but required fields (shipping address, checkout fields)
     * Age verification, custom fields, delivery preferences needed
     * Items and pricing are valid, just needs customer input
     * validation_issues array indicates what information is needed
     */
    public const string VALIDATION_STATUS__REQUIRES_ADDITIONAL_INFORMATION = 'REQUIRES_ADDITIONAL_INFORMATION';

    private const array STATUSES = [self::STATUS__CREATED, self::STATUS__COMPLETE, self::STATUS__READY, self::STATUS__INCOMPLETE];
    private const array VALIDATION_STATUSES = [self::VALIDATION_STATUS__VALID, self::VALIDATION_STATUS__INVALID, self::VALIDATION_STATUS__REQUIRES_ADDITIONAL_INFORMATION];

    #[OA\Property(property: 'id', type: 'string', readOnly: true)]
    protected string $id;

    #[OA\Property(
        property: 'status',
        type: 'string',
        enum: self::STATUSES,
        readOnly: true,
    )]
    protected string $status;

    #[OA\Property(
        property: 'validation_status',
        type: 'string',
        enum: self::VALIDATION_STATUSES,
        readOnly: true,
    )]
    protected string $validationStatus;

    /**
     * List of issues preventing checkout (empty = ready)
     */
    #[OA\Property(property: 'validation_issues', type: 'array', items: new OA\Items(ref: ValidationIssue::class))]
    protected ?ValidationIssueCollection $validationIssues = null;

    #[OA\Property(property: 'totals', ref: CartTotals::class)]
    protected ?CartTotals $totals = null;

    /**
     * Successfully applied coupons (server-calculated)
     */
    #[OA\Property(property: 'applied_coupons', type: 'array', items: new OA\Items(ref: AppliedCoupon::class))]
    protected ?AppliedCouponCollection $appliedCoupons = null;

    /**
     * Available shipping methods with selection state
     */
    #[OA\Property(property: 'available_shipping_options', type: 'array', items: new OA\Items(ref: ShippingOption::class))]
    protected ?ShippingOptionCollection $availableShippingOptions = null;

    /**
     * HATEOAS navigation links for cart operations
     */
    #[OA\Property(property: 'links', type: 'array', items: new OA\Items(ref: Link::class))]
    protected ?LinkCollection $links = null;

    /**
     * Products in the cart
     */
    #[OA\Property(property: 'items', type: 'array', items: new OA\Items(ref: CartItem::class))]
    protected ?CartItemCollection $items = null;

    #[OA\Property(property: 'customer', ref: Customer::class)]
    protected ?Customer $customer = null;

    #[OA\Property(property: 'shipping_address', ref: ShippingAddress::class)]
    protected ?ShippingAddress $shippingAddress = null;

    #[OA\Property(property: 'billing_address', ref: BillingAddress::class)]
    protected ?BillingAddress $billingAddress = null;

    #[OA\Property(property: 'payment_method', ref: PaymentMethod::class)]
    protected ?PaymentMethod $paymentMethod = null;

    /**
     * Custom checkout fields (age verification, etc.)
     */
    #[OA\Property(property: 'checkout_fields', type: 'array', items: new OA\Items(ref: CheckoutField::class))]
    protected ?CheckoutFieldCollection $checkoutFields = null;

    /**
     * Discount coupons to apply or remove from cart
     */
    #[OA\Property(property: 'coupons', type: 'array', items: new OA\Items(ref: Coupon::class))]
    protected ?CouponCollection $coupons = null;

    #[OA\Property(property: 'geo_coordinates', ref: GeoCoordinates::class)]
    protected ?GeoCoordinates $geoCoordinates = null;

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

    public function getValidationStatus(): string
    {
        return $this->validationStatus;
    }

    public function setValidationStatus(string $validationStatus): void
    {
        $this->validationStatus = $validationStatus;
    }

    public function getValidationIssues(): ValidationIssueCollection
    {
        return $this->validationIssues ??= new ValidationIssueCollection();
    }

    public function setValidationIssues(?ValidationIssueCollection $validationIssues): void
    {
        $this->validationIssues = $validationIssues;
    }

    public function getAppliedCoupons(): AppliedCouponCollection
    {
        return $this->appliedCoupons ??= new AppliedCouponCollection();
    }

    public function setAppliedCoupons(?AppliedCouponCollection $appliedCoupons): void
    {
        $this->appliedCoupons = $appliedCoupons;
    }

    public function getTotals(): ?CartTotals
    {
        return $this->totals;
    }

    public function setTotals(?CartTotals $totals): void
    {
        $this->totals = $totals;
    }

    public function getAvailableShippingOptions(): ShippingOptionCollection
    {
        return $this->availableShippingOptions ??= new ShippingOptionCollection();
    }

    public function setAvailableShippingOptions(?ShippingOptionCollection $availableShippingOptions): void
    {
        $this->availableShippingOptions = $availableShippingOptions;
    }

    public function getLinks(): LinkCollection
    {
        return $this->links ??= new LinkCollection();
    }

    public function setLinks(?LinkCollection $links): void
    {
        $this->links = $links;
    }

    public function getItems(): CartItemCollection
    {
        return $this->items ??= new CartItemCollection();
    }

    public function setItems(?CartItemCollection $items): void
    {
        $this->items = $items;
    }

    public function getCustomer(): ?Customer
    {
        return $this->customer;
    }

    public function setCustomer(?Customer $customer): void
    {
        $this->customer = $customer;
    }

    public function getShippingAddress(): ?ShippingAddress
    {
        return $this->shippingAddress;
    }

    public function setShippingAddress(?ShippingAddress $shippingAddress): void
    {
        $this->shippingAddress = $shippingAddress;
    }

    public function getBillingAddress(): ?BillingAddress
    {
        return $this->billingAddress;
    }

    public function setBillingAddress(?BillingAddress $billingAddress): void
    {
        $this->billingAddress = $billingAddress;
    }

    public function getPaymentMethod(): ?PaymentMethod
    {
        return $this->paymentMethod;
    }

    public function setPaymentMethod(?PaymentMethod $paymentMethod): void
    {
        $this->paymentMethod = $paymentMethod;
    }

    public function getCheckoutFields(): CheckoutFieldCollection
    {
        return $this->checkoutFields ??= new CheckoutFieldCollection();
    }

    public function setCheckoutFields(?CheckoutFieldCollection $checkoutFields): void
    {
        $this->checkoutFields = $checkoutFields;
    }

    public function getCoupons(): CouponCollection
    {
        return $this->coupons ??= new CouponCollection();
    }

    public function setCoupons(?CouponCollection $coupons): void
    {
        $this->coupons = $coupons;
    }

    public function getGeoCoordinates(): ?GeoCoordinates
    {
        return $this->geoCoordinates;
    }

    public function setGeoCoordinates(?GeoCoordinates $geoCoordinates): void
    {
        $this->geoCoordinates = $geoCoordinates;
    }
}
