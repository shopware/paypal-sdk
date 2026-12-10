<?php declare(strict_types=1);
/*
 * (c) shopware AG <info@shopware.com>
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Shopware\PayPalSDK\Tests\Unit\Struct\V2\Referral;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;
use Shopware\PayPalSDK\Struct\V2\Common\Money;
use Shopware\PayPalSDK\Struct\V2\Referral;
use Shopware\PayPalSDK\Struct\V2\Referral\BusinessEntity;
use Shopware\PayPalSDK\Struct\V2\Referral\BusinessEntity\BusinessIndustry;
use Shopware\PayPalSDK\Struct\V2\Referral\BusinessEntity\BusinessType;
use Shopware\PayPalSDK\Struct\V2\Referral\BusinessEntity\CurrencyRange;
use Shopware\PayPalSDK\Struct\V2\Referral\BusinessEntity\Email;
use Shopware\PayPalSDK\Struct\V2\Referral\BusinessEntity\EmailCollection;
use Shopware\PayPalSDK\Struct\V2\Referral\BusinessEntity\Name as BusinessName;
use Shopware\PayPalSDK\Struct\V2\Referral\BusinessEntity\NameCollection as BusinessNameCollection;
use Shopware\PayPalSDK\Struct\V2\Referral\BusinessEntity\Phone as BusinessPhone;
use Shopware\PayPalSDK\Struct\V2\Referral\BusinessEntity\PhoneCollection as BusinessPhoneCollection;
use Shopware\PayPalSDK\Struct\V2\Referral\FinancialInstruments;
use Shopware\PayPalSDK\Struct\V2\Referral\FinancialInstruments\Bank;
use Shopware\PayPalSDK\Struct\V2\Referral\FinancialInstruments\Bank\BranchLocation;
use Shopware\PayPalSDK\Struct\V2\Referral\FinancialInstruments\Bank\Mandate;
use Shopware\PayPalSDK\Struct\V2\Referral\FinancialInstruments\BankCollection;
use Shopware\PayPalSDK\Struct\V2\Referral\IndividualOwner;
use Shopware\PayPalSDK\Struct\V2\Referral\IndividualOwner\Address;
use Shopware\PayPalSDK\Struct\V2\Referral\IndividualOwner\AddressCollection;
use Shopware\PayPalSDK\Struct\V2\Referral\IndividualOwner\BirthDetails;
use Shopware\PayPalSDK\Struct\V2\Referral\IndividualOwner\Name;
use Shopware\PayPalSDK\Struct\V2\Referral\IndividualOwner\NameCollection;
use Shopware\PayPalSDK\Struct\V2\Referral\IndividualOwner\Phone;
use Shopware\PayPalSDK\Struct\V2\Referral\IndividualOwner\PhoneCollection;
use Shopware\PayPalSDK\Struct\V2\Referral\IndividualOwnerCollection;
use Shopware\PayPalSDK\Struct\V2\Referral\PartnerConfigOverride;

/**
 * Payloads shaped as customer_partner_referrals_v2 defines them.
 *
 * @internal
 */
#[CoversClass(Referral::class)]
#[CoversClass(BusinessEntity::class)]
#[CoversClass(IndividualOwner::class)]
#[CoversClass(FinancialInstruments::class)]
#[CoversClass(Bank::class)]
class SpecShapeTest extends TestCase
{
    public function testPrefillPayloadRoundTrips(): void
    {
        $referral = Referral::from(self::payload());

        static::assertSame(self::normalize(self::payload()), self::normalize($referral->jsonSerialize()));
    }

    public function testPrefillBuiltWithSettersSerializesToThePayload(): void
    {
        $businessEntity = new BusinessEntity();
        $businessEntity->setNames(new BusinessNameCollection([
            self::businessName('Example GmbH', BusinessName::TYPE_LEGAL_NAME),
            self::businessName('Example Shop', BusinessName::TYPE_DOING_BUSINESS_AS),
        ]));
        $businessEntity->setEmails(new EmailCollection([self::email('service@example.com')]));
        $businessEntity->setWebsite('https://example.com');
        $businessEntity->setPhones(new BusinessPhoneCollection([self::businessPhone()]));
        $businessEntity->setBusinessType(self::businessType());
        $businessEntity->setBusinessIndustry(self::businessIndustry());
        $businessEntity->setAnnualSalesVolumeRange(self::range('EUR', '120000', '600000'));
        $businessEntity->setAverageMonthlyVolumeRange(self::range('EUR', '10000', '50000'));
        $businessEntity->setBusinessDescription('Sells shoes online.');
        $businessEntity->setAddresses(BusinessEntity\AddressCollection::from([['country_code' => 'DE', 'type' => 'WORK']]));

        $referral = new Referral();
        $referral->setBusinessEntity($businessEntity);
        $referral->setIndividualOwners(new IndividualOwnerCollection([self::owner()]));
        $referral->setEmail('owner@example.com');
        $referral->setPreferredLanguageCode('de-DE');
        $referral->setTrackingId('tracking-1');
        $referral->setPartnerConfigOverride((new PartnerConfigOverride())->assign(['return_url' => 'https://example.com/return']));
        $referral->setFinancialInstruments(self::financialInstruments());
        $referral->setLegalCountryCode('DE');

        static::assertSame(self::normalize(self::payload()), self::normalize($referral->jsonSerialize()));
    }

    public function testHydratedPrefillIsTyped(): void
    {
        $referral = Referral::from(self::payload());

        static::assertSame('owner@example.com', $referral->getEmail());

        $business = $referral->getBusinessEntity();
        static::assertSame('Example GmbH', $business->getNames()->first()?->getBusinessName());
        static::assertSame(BusinessName::TYPE_LEGAL_NAME, $business->getNames()->first()->getType());
        static::assertSame('service@example.com', $business->getEmails()->first()?->getEmail());
        static::assertSame('https://example.com', $business->getWebsite());
        static::assertSame('49', $business->getPhones()->first()?->getCountryCode());
        static::assertSame(BusinessType::TYPE_ASSOCIATION, $business->getBusinessType()?->getType());
        static::assertSame(BusinessType::SUBTYPE_ASSO_TYPE_INCORPORATED, $business->getBusinessType()->getSubtype());
        static::assertSame('1004', $business->getBusinessIndustry()?->getCategory());
        static::assertSame('120000', $business->getAnnualSalesVolumeRange()?->getMinimumAmount()?->getValue());
        static::assertSame('EUR', $business->getAverageMonthlyVolumeRange()?->getMaximumAmount()?->getCurrencyCode());
        static::assertSame('Sells shoes online.', $business->getBusinessDescription());

        $owner = $referral->getIndividualOwners()->first();
        static::assertInstanceOf(IndividualOwner::class, $owner);
        static::assertSame(IndividualOwner::TYPE_PRIMARY, $owner->getType());
        static::assertSame('DE', $owner->getCitizenship());
        static::assertSame('Mustermann', $owner->getNames()->first()?->getSurname());
        static::assertSame('Hauptstraße 1', $owner->getAddresses()->first()?->getAddressLine1());
        static::assertSame(Phone::TYPE_MOBILE, $owner->getPhones()->first()?->getType());
        static::assertSame('1980-05-17', $owner->getBirthDetails()?->getDateOfBirth());

        $bank = $referral->getFinancialInstruments()?->getBanks()->first();
        static::assertInstanceOf(Bank::class, $bank);
        static::assertSame(Bank::ACCOUNT_TYPE_CHECKING, $bank->getAccountType());
        static::assertSame('123405668293', $bank->getAccountNumber());
        static::assertSame('DE', $bank->getBranchLocation()?->getCountryCode());
        static::assertTrue($bank->getMandate()?->isAccepted());
    }

    public function testPrefillIsOptional(): void
    {
        $referral = Referral::from([
            'business_entity' => ['addresses' => [['country_code' => 'DE']]],
            'tracking_id' => 'tracking-1',
        ]);

        static::assertNull($referral->getEmail());
        static::assertNull($referral->getFinancialInstruments());
        static::assertCount(0, $referral->getIndividualOwners());

        $business = $referral->getBusinessEntity();
        static::assertNull($business->getWebsite());
        static::assertNull($business->getBusinessType());
        static::assertNull($business->getBusinessIndustry());
        static::assertNull($business->getAnnualSalesVolumeRange());
        static::assertNull($business->getAverageMonthlyVolumeRange());
        static::assertNull($business->getBusinessDescription());
        static::assertCount(0, $business->getNames());
        static::assertCount(0, $business->getEmails());
        static::assertCount(0, $business->getPhones());

        static::assertSame(
            [
                'business_entity' => ['addresses' => [['country_code' => 'DE', 'type' => 'WORK']]],
                'tracking_id' => 'tracking-1',
            ],
            $referral->jsonSerialize(),
        );
    }

    public function testSingleValueTypesDefaultToTheirValue(): void
    {
        static::assertSame(Email::TYPE_CUSTOMER_SERVICE, (new Email())->getType());
        static::assertSame(Name::TYPE_LEGAL, (new Name())->getType());
        static::assertSame(Address::TYPE_HOME, (new Address())->getType());
    }

    /**
     * The `customer_partner_referrals_v2` request example, narrowed to the prefill fields.
     *
     * @return array<string, mixed>
     */
    private static function payload(): array
    {
        return [
            'business_entity' => [
                'addresses' => [['country_code' => 'DE', 'type' => 'WORK']],
                'names' => [
                    ['business_name' => 'Example GmbH', 'type' => 'LEGAL_NAME'],
                    ['business_name' => 'Example Shop', 'type' => 'DOING_BUSINESS_AS'],
                ],
                'emails' => [['type' => 'CUSTOMER_SERVICE', 'email' => 'service@example.com']],
                'website' => 'https://example.com',
                'phones' => [[
                    'country_code' => '49',
                    'national_number' => '3012345678',
                    'extension_number' => '12',
                    'type' => 'CUSTOMER_SERVICE',
                ]],
                'business_type' => ['type' => 'ASSOCIATION', 'subtype' => 'ASSO_TYPE_INCORPORATED'],
                'business_industry' => ['category' => '1004', 'mcc_code' => '2025', 'subcategory' => '8049'],
                'annual_sales_volume_range' => [
                    'minimum_amount' => ['currency_code' => 'EUR', 'value' => '120000'],
                    'maximum_amount' => ['currency_code' => 'EUR', 'value' => '600000'],
                ],
                'average_monthly_volume_range' => [
                    'minimum_amount' => ['currency_code' => 'EUR', 'value' => '10000'],
                    'maximum_amount' => ['currency_code' => 'EUR', 'value' => '50000'],
                ],
                'business_description' => 'Sells shoes online.',
            ],
            'individual_owners' => [[
                'names' => [[
                    'prefix' => 'Dr.',
                    'given_name' => 'Erika',
                    'surname' => 'Mustermann',
                    'middle_name' => 'Maria',
                    'suffix' => 'Jr.',
                    'full_name' => 'Dr. Erika Maria Mustermann Jr.',
                    'type' => 'LEGAL',
                ]],
                'citizenship' => 'DE',
                'addresses' => [[
                    'address_line_1' => 'Hauptstraße 1',
                    'address_line_2' => 'Hinterhaus',
                    'admin_area_2' => 'Berlin',
                    'admin_area_1' => 'BE',
                    'postal_code' => '10115',
                    'country_code' => 'DE',
                    'type' => 'HOME',
                ]],
                'phones' => [[
                    'country_code' => '49',
                    'national_number' => '15112345678',
                    'extension_number' => '1',
                    'type' => 'MOBILE',
                ]],
                'birth_details' => ['date_of_birth' => '1980-05-17'],
                'type' => 'PRIMARY',
            ]],
            'email' => 'owner@example.com',
            'preferred_language_code' => 'de-DE',
            'tracking_id' => 'tracking-1',
            'partner_config_override' => ['return_url' => 'https://example.com/return'],
            'financial_instruments' => [
                'banks' => [[
                    'nick_name' => 'Main-account',
                    'account_number' => '123405668293',
                    'account_type' => 'CHECKING',
                    'currency_code' => 'EUR',
                    'branch_location' => [
                        'address_line_1' => 'Bankstraße 2',
                        'address_line_2' => 'Filiale 3',
                        'admin_area_2' => 'Berlin',
                        'admin_area_1' => 'BE',
                        'postal_code' => '10117',
                        'country_code' => 'DE',
                    ],
                    'mandate' => ['accepted' => true],
                ]],
            ],
            'legal_country_code' => 'DE',
        ];
    }

    private static function businessName(string $name, string $type): BusinessName
    {
        $businessName = new BusinessName();
        $businessName->setBusinessName($name);
        $businessName->setType($type);

        return $businessName;
    }

    private static function email(string $address): Email
    {
        $email = new Email();
        $email->setEmail($address);

        return $email;
    }

    private static function businessPhone(): BusinessPhone
    {
        $phone = new BusinessPhone();
        $phone->setCountryCode('49');
        $phone->setNationalNumber('3012345678');
        $phone->setExtensionNumber('12');
        $phone->setType(BusinessPhone::TYPE_CUSTOMER_SERVICE);

        return $phone;
    }

    private static function businessType(): BusinessType
    {
        $type = new BusinessType();
        $type->setType(BusinessType::TYPE_ASSOCIATION);
        $type->setSubtype(BusinessType::SUBTYPE_ASSO_TYPE_INCORPORATED);

        return $type;
    }

    private static function businessIndustry(): BusinessIndustry
    {
        $industry = new BusinessIndustry();
        $industry->setCategory('1004');
        $industry->setMccCode('2025');
        $industry->setSubcategory('8049');

        return $industry;
    }

    private static function range(string $currency, string $minimum, string $maximum): CurrencyRange
    {
        $range = new CurrencyRange();
        $range->setMinimumAmount(self::money($currency, $minimum));
        $range->setMaximumAmount(self::money($currency, $maximum));

        return $range;
    }

    private static function money(string $currency, string $value): Money
    {
        $money = new Money();
        $money->setCurrencyCode($currency);
        $money->setValue($value);

        return $money;
    }

    private static function owner(): IndividualOwner
    {
        $name = new Name();
        $name->setPrefix('Dr.');
        $name->setGivenName('Erika');
        $name->setSurname('Mustermann');
        $name->setMiddleName('Maria');
        $name->setSuffix('Jr.');
        $name->setFullName('Dr. Erika Maria Mustermann Jr.');

        $address = new Address();
        $address->setAddressLine1('Hauptstraße 1');
        $address->setAddressLine2('Hinterhaus');
        $address->setAdminArea2('Berlin');
        $address->setAdminArea1('BE');
        $address->setPostalCode('10115');
        $address->setCountryCode('DE');

        $phone = new Phone();
        $phone->setCountryCode('49');
        $phone->setNationalNumber('15112345678');
        $phone->setExtensionNumber('1');
        $phone->setType(Phone::TYPE_MOBILE);

        $birthDetails = new BirthDetails();
        $birthDetails->setDateOfBirth('1980-05-17');

        $owner = new IndividualOwner();
        $owner->setNames(new NameCollection([$name]));
        $owner->setCitizenship('DE');
        $owner->setAddresses(new AddressCollection([$address]));
        $owner->setPhones(new PhoneCollection([$phone]));
        $owner->setBirthDetails($birthDetails);
        $owner->setType(IndividualOwner::TYPE_PRIMARY);

        return $owner;
    }

    private static function financialInstruments(): FinancialInstruments
    {
        $branch = new BranchLocation();
        $branch->setAddressLine1('Bankstraße 2');
        $branch->setAddressLine2('Filiale 3');
        $branch->setAdminArea2('Berlin');
        $branch->setAdminArea1('BE');
        $branch->setPostalCode('10117');
        $branch->setCountryCode('DE');

        $mandate = new Mandate();
        $mandate->setAccepted(true);

        $bank = new Bank();
        $bank->setNickName('Main-account');
        $bank->setAccountNumber('123405668293');
        $bank->setAccountType(Bank::ACCOUNT_TYPE_CHECKING);
        $bank->setCurrencyCode('EUR');
        $bank->setBranchLocation($branch);
        $bank->setMandate($mandate);

        $financialInstruments = new FinancialInstruments();
        $financialInstruments->setBanks(new BankCollection([$bank]));

        return $financialInstruments;
    }

    /**
     * Sorts object keys so a payload compares equal whatever order its fields were written in.
     */
    private static function normalize(mixed $value): mixed
    {
        if (!\is_array($value)) {
            return $value;
        }

        $value = array_map(self::normalize(...), $value);
        if (!array_is_list($value)) {
            ksort($value);
        }

        return $value;
    }
}
