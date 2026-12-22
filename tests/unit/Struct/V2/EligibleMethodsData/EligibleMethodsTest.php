<?php declare(strict_types=1);
/*
 * (c) shopware AG <info@shopware.com>
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Shopware\PayPalSDK\Tests\Unit\Struct\V2\EligibleMethodsData;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Shopware\PayPalSDK\Struct\Struct;
use Shopware\PayPalSDK\Struct\V2\EligibleMethodsData\EligibleMethods;
use Shopware\PayPalSDK\Struct\V2\EligibleMethodsData\EligibleMethods\Afterpay;
use Shopware\PayPalSDK\Struct\V2\EligibleMethodsData\EligibleMethods\Bancontact;
use Shopware\PayPalSDK\Struct\V2\EligibleMethodsData\EligibleMethods\Bizum;
use Shopware\PayPalSDK\Struct\V2\EligibleMethodsData\EligibleMethods\Blik;
use Shopware\PayPalSDK\Struct\V2\EligibleMethodsData\EligibleMethods\Boletobancario;
use Shopware\PayPalSDK\Struct\V2\EligibleMethodsData\EligibleMethods\Eps;
use Shopware\PayPalSDK\Struct\V2\EligibleMethodsData\EligibleMethods\Ideal;
use Shopware\PayPalSDK\Struct\V2\EligibleMethodsData\EligibleMethods\Klarna;
use Shopware\PayPalSDK\Struct\V2\EligibleMethodsData\EligibleMethods\Multibanco;
use Shopware\PayPalSDK\Struct\V2\EligibleMethodsData\EligibleMethods\MyBank;
use Shopware\PayPalSDK\Struct\V2\EligibleMethodsData\EligibleMethods\OxxoPay;
use Shopware\PayPalSDK\Struct\V2\EligibleMethodsData\EligibleMethods\P24;
use Shopware\PayPalSDK\Struct\V2\EligibleMethodsData\EligibleMethods\Paypal;
use Shopware\PayPalSDK\Struct\V2\EligibleMethodsData\EligibleMethods\Swish;
use Shopware\PayPalSDK\Struct\V2\EligibleMethodsData\EligibleMethods\Trustly;
use Shopware\PayPalSDK\Struct\V2\EligibleMethodsData\EligibleMethods\Venmo;

/**
 * @internal
 */
#[CoversClass(EligibleMethods::class)]
class EligibleMethodsTest extends TestCase
{
    /**
     * @param class-string<Struct> $methodClass
     */
    #[DataProvider('provideMethodWithoutDetailsIsEligible')]
    public function testMethodWithoutDetailsIsEligible(string $json, string $methodClass): void
    {
        $eligibleMethods = $this->decode($json);

        static::assertTrue($eligibleMethods->has($methodClass));
        static::assertSame($json, \json_encode($eligibleMethods, \JSON_THROW_ON_ERROR));
    }

    /**
     * @return iterable<string, array{string, class-string<Struct>}>
     */
    public static function provideMethodWithoutDetailsIsEligible(): iterable
    {
        yield 'Afterpay' => ['{"afterpay":{}}', Afterpay::class];
        yield 'Bancontact' => ['{"bancontact":{}}', Bancontact::class];
        yield 'Bizum' => ['{"bizum":{}}', Bizum::class];
        yield 'Blik' => ['{"blik":{}}', Blik::class];
        yield 'Boleto Bancário' => ['{"boletobancario":{}}', Boletobancario::class];
        yield 'eps' => ['{"eps":{}}', Eps::class];
        yield 'iDEAL' => ['{"ideal":{}}', Ideal::class];
        yield 'Klarna' => ['{"klarna":{}}', Klarna::class];
        yield 'Multibanco' => ['{"multibanco":{}}', Multibanco::class];
        yield 'MyBank' => ['{"mybank":{}}', MyBank::class];
        yield 'OXXO' => ['{"oxxo_pay":{}}', OxxoPay::class];
        yield 'Przelewy24' => ['{"p24":{}}', P24::class];
        yield 'Swish' => ['{"swish":{}}', Swish::class];
        yield 'Trustly' => ['{"trustly":{}}', Trustly::class];
    }

    public function testOnlyListedMethodsAreEligible(): void
    {
        $eligibleMethods = $this->decode('{"paypal":{"can_be_vaulted":true},"blik":{},"p24":{},"payu":{},"klarna":null}');

        static::assertTrue($eligibleMethods->getPayPal()?->isCanBeVaulted());
        static::assertTrue($eligibleMethods->has(Paypal::class));
        static::assertTrue($eligibleMethods->has(Blik::class));
        static::assertTrue($eligibleMethods->has(P24::class));
        static::assertFalse($eligibleMethods->has(Klarna::class));
        static::assertFalse($eligibleMethods->has(Bancontact::class));
    }

    public function testVenmoIsNotMistakenForPaypal(): void
    {
        $eligibleMethods = $this->decode('{"venmo":{"can_be_vaulted":true}}');

        static::assertTrue($eligibleMethods->has(Venmo::class));
        static::assertFalse($eligibleMethods->has(Paypal::class));
        static::assertSame('{"venmo":{"can_be_vaulted":true}}', \json_encode($eligibleMethods, \JSON_THROW_ON_ERROR));
    }

    private function decode(string $json): EligibleMethods
    {
        $data = \json_decode($json, true, flags: \JSON_THROW_ON_ERROR);
        static::assertIsArray($data);

        return EligibleMethods::from($data);
    }
}
