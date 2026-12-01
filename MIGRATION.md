# Migration

## 2.x to 3.0

PHP 8.4 or newer is required.

### Behavior

Code keeps running after these changes, but sends, receives or throws something else.

- Cached 2.x tokens do not work with 3.x. Clear the token cache, or use a separate cache namespace during rolling deployments.
- Requests, token requests included, send `Prefer: return=representation` unless you set it. Use `$context->withPreferRepresentation(false)` for `return=minimal`.
- Structs no longer preset fields, so a request only carries what you set. Set these where you relied on the old value:
  - `V2\Order::$intent` (`CAPTURE`)
  - `V2\Order\ApplicationContext` and `PaymentSource\Common\ExperienceContext`: `landingPage` (`NO_PREFERENCE`), `shippingPreference` (`SET_PROVIDED_ADDRESS`), `userAction` (`PAY_NOW`)
  - `V1\Payment::$intent` (`sale`); `V1\Payment\ApplicationContext`: `shippingPreference` (`SET_PROVIDED_ADDRESS`), `userAction` (`commit`); `V1\Subscription\ApplicationContext`: `shippingPreference` (`SET_PROVIDED_ADDRESS`), `userAction` (`SUBSCRIBE_NOW`)
  - `PaymentSource\Common\Attributes`: `Vault::$permitMultiplePaymentTokens` (`true`), `Verification::$method` (`SCA_ALWAYS`), `Token::$type` (`BANK_REFERENCE_TOKEN`), `Mandate::$type` (`ONE_OFF`); `AppSwitchContext\MobileWebContext::$returnFlow` (`AUTO`)
  - `V2\Order\Tracker::$notifyPayer` (`false`); `PurchaseUnit\ShippingOption`: `type` (`SHIPPING`), `selected` (`false`)
  - `V2\Referral`: `products` and `capabilities`; `Referral\Operation::$operation` (`API_INTEGRATION`); `RestApiIntegration`: `integrationMethod` (`PAYPAL`), `integrationType` (`THIRD_PARTY`); `PartnerConfigOverride::$partnerLogoUrl`; `LegalConsent::$granted` (`true`)
  - `FindEligibleMethods\Preferences\PaymentSourceConstraint`: `constraintType` (`INCLUDE`), `paymentSources` (`[]`)
  - AgenticCommerce: `GiftOptions::$isGift`, `Value\GiftRecipientEmailValue::$verified`, `Value\AgeVerificationValue::$confirmed` (all `false`)
- `jsonSerialize()` omits `null` properties and empty collections, which most 2.x structs sent as `null` and `[]`. Structs that filtered their output with `array_filter()`, like `Order`, `PaymentSource` and the AgenticCommerce structs, now send `false`, `0` and `''`. Inherited properties come first.
- An empty nested struct or collection element is serialized as `{}` instead of `[]`, and so is an empty request body.
- `EligibleMethods::$p24` is sent as `p24` instead of `p_2_4`, `Link::$encType` as `encType` instead of `enc_type`, and `PaymentSource::$myBank`, now `$mybank`, as `mybank` instead of `my_bank`.
- `CaseConverter::normalize()` keeps `p24`, `encType`, `line1` and `line2` as they are, instead of returning `p_2_4`, `enc_type`, `line_1` and `line_2`. `PaymentSource` and V1 `Address` already sent `p24`, `line1` and `line2`.
- Collection getters return an empty collection instead of `null` or throwing, and keep it, so `$order->getLinks()->add($link)` persists. Array getters return `[]` instead of `null`.
- `$collection[] = $element` adds and validates the element. It did nothing before.
- `Struct::assign()` throws a `LogicException` instead of an `Error` for a property typed as an abstract struct or as a union with a struct or collection. Override `assign()` to hydrate such a property.
- `PurchaseUnit\Item::MAX_LENGTH_NAME` is 127 UTF-16 code units instead of 120 characters, so an emoji counts twice. Shorten names with `Utf16::truncate($name, Item::MAX_LENGTH_NAME)` instead of `mb_substr()`.
- Exceptions:
  - `OAuthApiException` means PayPal rejected the credentials, the access token or the auth assertion: every HTTP 401 except `invalid_domain`, whatever the body. Other OAuth errors, like `unsupported_grant_type`, are a plain `ApiException`. A 401 without an OAuth error keeps its REST name, like `AUTHENTICATION_FAILURE`, or is `UNKNOWN`, instead of `INVALID_CLIENT`.
  - Every HTTP 429 is a `RetryAfterApiException`, also without an error body.
  - The OAuth error code constants hold the lowercase codes PayPal sends: `ApiException::CODE_INVALID_CLIENT` is `invalid_client`, no longer `INVALID_CLIENT`.
  - `ApiException::$debugId` replaces `ErrorApiException::$debugId` and is `null` instead of `''` without a debug ID. Like `getDebugId()`, it holds the `PayPal-Debug-Id` header, else the body's `debug_id`.

### API

PHP or PHPStan reports these.

- Class and interface constants declare their types. Overrides must declare compatible types.
- `RequestService` takes separate request, stream and URI factories: `new RequestService($factory, $factory, $factory)`.
- `TokenGatewayInterface::getToken()` takes `bool $refresh = false`. Implementations must bypass the cache when it is `true`.
- `PaymentGateway::voidAuthorization()` returns `?Authorization`, which is `null` for an empty response.
- `ErrorApiException` is removed. Every `ApiException` has `getDetails()` and `getLinks()`, empty without a REST error body, and `is()` checks the issues too. Replace `$e instanceof ErrorApiException ? $e->getDetails() : …` with `$e->getDetails()`. `ApiException` takes the arguments of the former `ErrorApiException`: `new ApiException($code, $reason, $response, $debugId, $links, $details)`.
- `Struct::from(Order::class, $data)` is `Order::from($data)`, and `Collection::createFromAssociative()` is `Collection::from()`.
- `Webhook\Event::identifyResourceType()` is private. Override `identifyResource()` instead.
- `Webhook\Event::getResourceVersion()` and `getResourceType()` return `null` when PayPal leaves the field out. Such resources still resolve as version `1.0`.
- `Token` and `ClientToken` expiration dates are `DateTimeImmutable`. Pass the result of `modify()` to `setExpireDateTime()`.
- Collection setters accept `null`.
- Boolean getters start with `is`: `Transactions\CartInfo::getTaxInclusive()`, `GiftOptions::getGiftWrap()`, `PricingErrorContext::getRequiredCurrencyConsistency()`, `ShippingErrorContext::getPoBoxDetected()` and `InventoryIssueContext::getUpgradeAvailable()` are now `is…()`.
- `Reporting\Balance::isPrimary()`, `V2\Order\Tracker::isNotifyPayer()`, `Shipping\Tracker::isNotifyPayer()`, `Attributes\Vault::isPermitMultiplePaymentTokens()` and `GiftRecipientEmailValue::isVerified()` return `?bool`.
- `SupplementaryData\Card` holds `level2` and `level3`, and `SupplementaryData\Risk` holds `customer`. Their `address` is removed.
- `StoredCredential::$previousNetworkTransactionReference` is a `NetworkTransactionReference` instead of a string.
- Disputes: `MoneyMovement::$amount` is `V1\Common\Money`. Sub-reasons and refund IDs are string arrays, and `SubReason`, `RefundId` and their collections are removed.
- `Shipping\Tracker\Item` no longer limits the name, and its `MAX_LENGTH_NAME` is removed.
- Getters of fields PayPal can leave out return `null` instead of throwing, and their setters accept `null`. This affects optional request fields, like the URLs, `brandName` and `locale` of `ExperienceContext`, and fields of `Order`, `PurchaseUnit`, `Token` and many nested structs, like `Payments\Payment::$createTime`, `Shipping::$address` and `Amount\Breakdown::$shipping`.

### OpenAPI schemas

These change the schemas generated from `#[OA\…]` attributes, and the TypeScript types generated from them.

- `#[OA\Property]` names the JSON field, like `purchase_units`, and `required` lists these names, so generated types match the JSON without renaming. A processor that renames properties breaks `line1`, `p24` and `encType`.
- Types `bool` and `float` are `boolean` and `number`.
- `nullable` is gone, since `null` is never serialized. `required` lists the fields that are always present, so the others are optional instead of `| null`. A processor that marks every property of a schema without `required` as required must skip SDK schemas, which leave `required` out when all fields are optional.
- The schemas describe responses: required fields only PayPal sends, like `Order::$id`, are `readOnly`, and fields that are optional in requests, like `Capture::$finalCapture`, are still required.
