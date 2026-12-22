<?php declare(strict_types=1);
/*
 * (c) shopware AG <info@shopware.com>
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Shopware\PayPalSDK\Struct\V2\EligibleMethodsData;

use OpenApi\Attributes as OA;
use Shopware\PayPalSDK\Struct\Struct;
use Shopware\PayPalSDK\Struct\V2\EligibleMethodsData\EligibleMethods\AdvancedCards;
use Shopware\PayPalSDK\Struct\V2\EligibleMethodsData\EligibleMethods\Afterpay;
use Shopware\PayPalSDK\Struct\V2\EligibleMethodsData\EligibleMethods\ApplePay;
use Shopware\PayPalSDK\Struct\V2\EligibleMethodsData\EligibleMethods\Bancontact;
use Shopware\PayPalSDK\Struct\V2\EligibleMethodsData\EligibleMethods\Bizum;
use Shopware\PayPalSDK\Struct\V2\EligibleMethodsData\EligibleMethods\Blik;
use Shopware\PayPalSDK\Struct\V2\EligibleMethodsData\EligibleMethods\Boletobancario;
use Shopware\PayPalSDK\Struct\V2\EligibleMethodsData\EligibleMethods\Eps;
use Shopware\PayPalSDK\Struct\V2\EligibleMethodsData\EligibleMethods\GooglePay;
use Shopware\PayPalSDK\Struct\V2\EligibleMethodsData\EligibleMethods\Ideal;
use Shopware\PayPalSDK\Struct\V2\EligibleMethodsData\EligibleMethods\Klarna;
use Shopware\PayPalSDK\Struct\V2\EligibleMethodsData\EligibleMethods\Multibanco;
use Shopware\PayPalSDK\Struct\V2\EligibleMethodsData\EligibleMethods\MyBank;
use Shopware\PayPalSDK\Struct\V2\EligibleMethodsData\EligibleMethods\OxxoPay;
use Shopware\PayPalSDK\Struct\V2\EligibleMethodsData\EligibleMethods\P24;
use Shopware\PayPalSDK\Struct\V2\EligibleMethodsData\EligibleMethods\Paypal;
use Shopware\PayPalSDK\Struct\V2\EligibleMethodsData\EligibleMethods\PaypalPayLater;
use Shopware\PayPalSDK\Struct\V2\EligibleMethodsData\EligibleMethods\Swish;
use Shopware\PayPalSDK\Struct\V2\EligibleMethodsData\EligibleMethods\Trustly;
use Shopware\PayPalSDK\Struct\V2\EligibleMethodsData\EligibleMethods\Venmo;

/**
 * @experimental
 */
#[OA\Schema(schema: 'paypal_v2_eligible_methods_data_eligible_methods')]
class EligibleMethods extends Struct
{
    #[OA\Property(property: 'paypal', ref: Paypal::class)]
    protected ?Paypal $paypal = null;

    #[OA\Property(property: 'paypal_pay_later', ref: PaypalPayLater::class)]
    protected ?PaypalPayLater $paypalPayLater = null;

    #[OA\Property(property: 'apple_pay', ref: ApplePay::class)]
    protected ?ApplePay $applePay = null;

    #[OA\Property(property: 'google_pay', ref: GooglePay::class)]
    protected ?GooglePay $googlePay = null;

    #[OA\Property(property: 'advanced_cards', ref: AdvancedCards::class)]
    protected ?AdvancedCards $advancedCards = null;

    #[OA\Property(property: 'eps', ref: Eps::class)]
    protected ?Eps $eps = null;

    #[OA\Property(property: 'p24', ref: P24::class)]
    protected ?P24 $p24 = null;

    #[OA\Property(property: 'blik', ref: Blik::class)]
    protected ?Blik $blik = null;

    #[OA\Property(property: 'ideal', ref: Ideal::class)]
    protected ?Ideal $ideal = null;

    #[OA\Property(property: 'bizum', ref: Bizum::class)]
    protected ?Bizum $bizum = null;

    #[OA\Property(property: 'bancontact', ref: Bancontact::class)]
    protected ?Bancontact $bancontact = null;

    #[OA\Property(property: 'klarna', ref: Klarna::class)]
    protected ?Klarna $klarna = null;

    #[OA\Property(property: 'oxxo_pay', ref: OxxoPay::class)]
    protected ?OxxoPay $oxxoPay = null;

    #[OA\Property(property: 'multibanco', ref: Multibanco::class)]
    protected ?Multibanco $multibanco = null;

    #[OA\Property(property: 'mybank', ref: MyBank::class)]
    protected ?MyBank $mybank = null;

    #[OA\Property(property: 'boletobancario', ref: Boletobancario::class)]
    protected ?Boletobancario $boletobancario = null;

    #[OA\Property(property: 'afterpay', ref: Afterpay::class)]
    protected ?Afterpay $afterpay = null;

    #[OA\Property(property: 'swish', ref: Swish::class)]
    protected ?Swish $swish = null;

    #[OA\Property(property: 'trustly', ref: Trustly::class)]
    protected ?Trustly $trustly = null;

    #[OA\Property(property: 'venmo', ref: Venmo::class)]
    protected ?Venmo $venmo = null;

    /**
     * PayPal lists an eligible method without details as an empty object, which {@see Struct::assign()} skips.
     * A null entry keeps such a method from being empty and is itself ignored.
     */
    public function assign(#[\SensitiveParameter] array $data): static
    {
        return parent::assign(\array_map(static fn (mixed $method): mixed => $method === [] ? [null] : $method, $data));
    }

    public function getPayPal(): ?Paypal
    {
        return $this->paypal;
    }

    public function setPayPal(?Paypal $paypal): void
    {
        $this->paypal = $paypal;
    }

    public function getPayPalPayLater(): ?PaypalPayLater
    {
        return $this->paypalPayLater;
    }

    public function setPayPalPayLater(?PaypalPayLater $paypalPayLater): void
    {
        $this->paypalPayLater = $paypalPayLater;
    }

    public function getApplePay(): ?ApplePay
    {
        return $this->applePay;
    }

    public function setApplePay(?ApplePay $applePay): void
    {
        $this->applePay = $applePay;
    }

    public function getGooglePay(): ?GooglePay
    {
        return $this->googlePay;
    }

    public function setGooglePay(?GooglePay $googlePay): void
    {
        $this->googlePay = $googlePay;
    }

    public function getAdvancedCards(): ?AdvancedCards
    {
        return $this->advancedCards;
    }

    public function setAdvancedCards(?AdvancedCards $advancedCards): void
    {
        $this->advancedCards = $advancedCards;
    }

    public function getEps(): ?Eps
    {
        return $this->eps;
    }

    public function setEps(?Eps $eps): void
    {
        $this->eps = $eps;
    }

    public function getP24(): ?P24
    {
        return $this->p24;
    }

    public function setP24(?P24 $p24): void
    {
        $this->p24 = $p24;
    }

    public function getBlik(): ?Blik
    {
        return $this->blik;
    }

    public function setBlik(?Blik $blik): void
    {
        $this->blik = $blik;
    }

    public function getIdeal(): ?Ideal
    {
        return $this->ideal;
    }

    public function setIdeal(?Ideal $ideal): void
    {
        $this->ideal = $ideal;
    }

    public function getBizum(): ?Bizum
    {
        return $this->bizum;
    }

    public function setBizum(?Bizum $bizum): void
    {
        $this->bizum = $bizum;
    }

    public function getBancontact(): ?Bancontact
    {
        return $this->bancontact;
    }

    public function setBancontact(?Bancontact $bancontact): void
    {
        $this->bancontact = $bancontact;
    }

    public function getKlarna(): ?Klarna
    {
        return $this->klarna;
    }

    public function setKlarna(?Klarna $klarna): void
    {
        $this->klarna = $klarna;
    }

    public function getOxxoPay(): ?OxxoPay
    {
        return $this->oxxoPay;
    }

    public function setOxxoPay(?OxxoPay $oxxoPay): void
    {
        $this->oxxoPay = $oxxoPay;
    }

    public function getMultibanco(): ?Multibanco
    {
        return $this->multibanco;
    }

    public function setMultibanco(?Multibanco $multibanco): void
    {
        $this->multibanco = $multibanco;
    }

    public function getMybank(): ?MyBank
    {
        return $this->mybank;
    }

    public function setMybank(?MyBank $mybank): void
    {
        $this->mybank = $mybank;
    }

    public function getBoletobancario(): ?Boletobancario
    {
        return $this->boletobancario;
    }

    public function setBoletobancario(?Boletobancario $boletobancario): void
    {
        $this->boletobancario = $boletobancario;
    }

    public function getAfterpay(): ?Afterpay
    {
        return $this->afterpay;
    }

    public function setAfterpay(?Afterpay $afterpay): void
    {
        $this->afterpay = $afterpay;
    }

    public function getSwish(): ?Swish
    {
        return $this->swish;
    }

    public function setSwish(?Swish $swish): void
    {
        $this->swish = $swish;
    }

    public function getTrustly(): ?Trustly
    {
        return $this->trustly;
    }

    public function setTrustly(?Trustly $trustly): void
    {
        $this->trustly = $trustly;
    }

    public function getVenmo(): ?Venmo
    {
        return $this->venmo;
    }

    public function setVenmo(?Venmo $venmo): void
    {
        $this->venmo = $venmo;
    }

    /**
     * @param class-string<Struct> $methodClass
     */
    public function has(string $methodClass): bool
    {
        foreach (\get_object_vars($this) as $eligibleMethod) {
            // strict comparison to avoid matching subclasses, e.g. `has(Paypal::class)` should not match `PaypalPayLater`
            if (\is_object($eligibleMethod) && $eligibleMethod::class === $methodClass) {
                return true;
            }
        }

        return false;
    }
}
