<?php declare(strict_types=1);
/*
 * (c) shopware AG <info@shopware.com>
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Shopware\PayPalSDK\Struct\V2\Order;

use OpenApi\Attributes as OA;
use Shopware\PayPalSDK\Struct\Struct;
use Shopware\PayPalSDK\Struct\V2\Order\PaymentSource\AbstractPaymentSource;
use Shopware\PayPalSDK\Struct\V2\Order\PaymentSource\Afterpay;
use Shopware\PayPalSDK\Struct\V2\Order\PaymentSource\ApplePay;
use Shopware\PayPalSDK\Struct\V2\Order\PaymentSource\Bancontact;
use Shopware\PayPalSDK\Struct\V2\Order\PaymentSource\Bank;
use Shopware\PayPalSDK\Struct\V2\Order\PaymentSource\Blik;
use Shopware\PayPalSDK\Struct\V2\Order\PaymentSource\Boletobancario;
use Shopware\PayPalSDK\Struct\V2\Order\PaymentSource\Card;
use Shopware\PayPalSDK\Struct\V2\Order\PaymentSource\Eps;
use Shopware\PayPalSDK\Struct\V2\Order\PaymentSource\GooglePay;
use Shopware\PayPalSDK\Struct\V2\Order\PaymentSource\Ideal;
use Shopware\PayPalSDK\Struct\V2\Order\PaymentSource\Klarna;
use Shopware\PayPalSDK\Struct\V2\Order\PaymentSource\Multibanco;
use Shopware\PayPalSDK\Struct\V2\Order\PaymentSource\MyBank;
use Shopware\PayPalSDK\Struct\V2\Order\PaymentSource\Oxxo;
use Shopware\PayPalSDK\Struct\V2\Order\PaymentSource\P24;
use Shopware\PayPalSDK\Struct\V2\Order\PaymentSource\Paypal;
use Shopware\PayPalSDK\Struct\V2\Order\PaymentSource\PayUponInvoice;
use Shopware\PayPalSDK\Struct\V2\Order\PaymentSource\Swish;
use Shopware\PayPalSDK\Struct\V2\Order\PaymentSource\Token;
use Shopware\PayPalSDK\Struct\V2\Order\PaymentSource\Trustly;
use Shopware\PayPalSDK\Struct\V2\Order\PaymentSource\Venmo;

#[OA\Schema(schema: 'paypal_v2_order_payment_source')]
class PaymentSource extends Struct
{
    #[OA\Property(property: 'afterpay', ref: Afterpay::class)]
    protected ?Afterpay $afterpay = null;

    #[OA\Property(property: 'apple_pay', ref: ApplePay::class)]
    protected ?ApplePay $applePay = null;

    #[OA\Property(property: 'pay_upon_invoice', ref: PayUponInvoice::class)]
    protected ?PayUponInvoice $payUponInvoice = null;

    #[OA\Property(property: 'bancontact', ref: Bancontact::class)]
    protected ?Bancontact $bancontact = null;

    #[OA\Property(property: 'blik', ref: Blik::class)]
    protected ?Blik $blik = null;

    #[OA\Property(property: 'boletobancario', ref: Boletobancario::class)]
    protected ?Boletobancario $boletobancario = null;

    #[OA\Property(property: 'card', ref: Card::class)]
    protected ?Card $card = null;

    #[OA\Property(property: 'eps', ref: Eps::class)]
    protected ?Eps $eps = null;

    #[OA\Property(property: 'ideal', ref: Ideal::class)]
    protected ?Ideal $ideal = null;

    #[OA\Property(property: 'klarna', ref: Klarna::class)]
    protected ?Klarna $klarna = null;

    #[OA\Property(property: 'multibanco', ref: Multibanco::class)]
    protected ?Multibanco $multibanco = null;

    #[OA\Property(property: 'mybank', ref: MyBank::class)]
    protected ?MyBank $mybank = null;

    #[OA\Property(property: 'oxxo', ref: Oxxo::class)]
    protected ?Oxxo $oxxo = null;

    #[OA\Property(property: 'p24', ref: P24::class)]
    protected ?P24 $p24 = null;

    #[OA\Property(property: 'paypal', ref: Paypal::class)]
    protected ?Paypal $paypal = null;

    #[OA\Property(property: 'swish', ref: Swish::class)]
    protected ?Swish $swish = null;

    #[OA\Property(property: 'token', ref: Token::class)]
    protected ?Token $token = null;

    #[OA\Property(property: 'trustly', ref: Trustly::class)]
    protected ?Trustly $trustly = null;

    #[OA\Property(property: 'google_pay', ref: GooglePay::class)]
    protected ?GooglePay $googlePay = null;

    #[OA\Property(property: 'venmo', ref: Venmo::class)]
    protected ?Venmo $venmo = null;

    #[OA\Property(property: 'bank', ref: Bank::class)]
    protected ?Bank $bank = null;

    public function getAfterpay(): ?Afterpay
    {
        return $this->afterpay;
    }

    public function setAfterpay(?Afterpay $afterpay): void
    {
        $this->afterpay = $afterpay;
    }

    public function getApplePay(): ?ApplePay
    {
        return $this->applePay;
    }

    public function setApplePay(?ApplePay $applePay): void
    {
        $this->applePay = $applePay;
    }

    public function getPayUponInvoice(): ?PayUponInvoice
    {
        return $this->payUponInvoice;
    }

    public function setPayUponInvoice(?PayUponInvoice $payUponInvoice): void
    {
        $this->payUponInvoice = $payUponInvoice;
    }

    public function getBancontact(): ?Bancontact
    {
        return $this->bancontact;
    }

    public function setBancontact(?Bancontact $bancontact): void
    {
        $this->bancontact = $bancontact;
    }

    public function getBlik(): ?Blik
    {
        return $this->blik;
    }

    public function setBlik(?Blik $blik): void
    {
        $this->blik = $blik;
    }

    public function getBoletobancario(): ?Boletobancario
    {
        return $this->boletobancario;
    }

    public function setBoletobancario(?Boletobancario $boletobancario): void
    {
        $this->boletobancario = $boletobancario;
    }

    public function getCard(): ?Card
    {
        return $this->card;
    }

    public function setCard(?Card $card): void
    {
        $this->card = $card;
    }

    public function getEps(): ?Eps
    {
        return $this->eps;
    }

    public function setEps(?Eps $eps): void
    {
        $this->eps = $eps;
    }

    public function getIdeal(): ?Ideal
    {
        return $this->ideal;
    }

    public function setIdeal(?Ideal $ideal): void
    {
        $this->ideal = $ideal;
    }

    public function getKlarna(): ?Klarna
    {
        return $this->klarna;
    }

    public function setKlarna(?Klarna $klarna): void
    {
        $this->klarna = $klarna;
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

    public function getOxxo(): ?Oxxo
    {
        return $this->oxxo;
    }

    public function setOxxo(?Oxxo $oxxo): void
    {
        $this->oxxo = $oxxo;
    }

    public function getP24(): ?P24
    {
        return $this->p24;
    }

    public function setP24(?P24 $p24): void
    {
        $this->p24 = $p24;
    }

    public function getPaypal(): ?Paypal
    {
        return $this->paypal;
    }

    public function setPaypal(?Paypal $paypal): void
    {
        $this->paypal = $paypal;
    }

    public function getSwish(): ?Swish
    {
        return $this->swish;
    }

    public function setSwish(?Swish $swish): void
    {
        $this->swish = $swish;
    }

    public function getToken(): ?Token
    {
        return $this->token;
    }

    public function setToken(?Token $token): void
    {
        $this->token = $token;
    }

    public function getTrustly(): ?Trustly
    {
        return $this->trustly;
    }

    public function setTrustly(?Trustly $trustly): void
    {
        $this->trustly = $trustly;
    }

    public function getGooglePay(): ?GooglePay
    {
        return $this->googlePay;
    }

    public function setGooglePay(?GooglePay $googlePay): void
    {
        $this->googlePay = $googlePay;
    }

    public function getVenmo(): ?Venmo
    {
        return $this->venmo;
    }

    public function setVenmo(?Venmo $venmo): void
    {
        $this->venmo = $venmo;
    }

    public function getBank(): ?Bank
    {
        return $this->bank;
    }

    public function setBank(?Bank $bank): void
    {
        $this->bank = $bank;
    }

    /**
     * @return array<string, mixed>
     */
    public function jsonSerialize(): array
    {
        $data = parent::jsonSerialize();

        if (isset($data['p_2_4'])) {
            $data['p24'] = $data['p_2_4'];
            unset($data['p_2_4']);
        }

        return $data;
    }

    /**
     * @template T
     *
     * @param class-string<T> $expectedType
     *
     * @return (T&AbstractPaymentSource)|null
     */
    public function first(string $expectedType = AbstractPaymentSource::class): ?AbstractPaymentSource
    {
        foreach ($this->getVars() as $paymentSource) {
            if ($paymentSource instanceof Bank) {
                foreach ($paymentSource->getVars() as $bankPaymentSource) {
                    if ($bankPaymentSource instanceof $expectedType && $bankPaymentSource instanceof AbstractPaymentSource) {
                        return $bankPaymentSource;
                    }
                }
            }

            if ($paymentSource instanceof $expectedType && $paymentSource instanceof AbstractPaymentSource) {
                return $paymentSource;
            }
        }

        return null;
    }
}
