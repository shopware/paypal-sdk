<?php declare(strict_types=1);
/*
 * (c) shopware AG <info@shopware.com>
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Shopware\PayPalSDK\Struct\V3\ManagedAccount;

use OpenApi\Attributes as OA;
use Shopware\PayPalSDK\Struct\Struct;
use Shopware\PayPalSDK\Struct\V2\Common\Address;
use Shopware\PayPalSDK\Struct\V3\Common\Email;
use Shopware\PayPalSDK\Struct\V3\Common\EmailCollection;
use Shopware\PayPalSDK\Struct\V3\Common\Name;
use Shopware\PayPalSDK\Struct\V3\Common\NameCollection;
use Shopware\PayPalSDK\Struct\V3\Common\PhoneNumber;
use Shopware\PayPalSDK\Struct\V3\Common\PhoneNumberCollection;
use Shopware\PayPalSDK\Struct\V3\ManagedAccount\IndividualOwner\BirthDetails;
use Shopware\PayPalSDK\Struct\V3\ManagedAccount\IndividualOwner\IdentificationDocument;
use Shopware\PayPalSDK\Struct\V3\ManagedAccount\IndividualOwner\IdentificationDocumentCollection;

#[OA\Schema(schema: 'paypal_v3_managed_account_individual_owner', required: ['id', 'primary_residence', 'birth_details'])]
class IndividualOwner extends Struct
{
    #[OA\Property(property: 'id', type: 'string')]
    protected string $id;

    #[OA\Property(property: 'names', type: 'array', items: new OA\Items(ref: Name::class))]
    protected ?NameCollection $names = null;

    #[OA\Property(property: 'primary_residence', ref: Address::class)]
    protected Address $primaryResidence;

    #[OA\Property(property: 'phone_numbers', type: 'array', items: new OA\Items(ref: PhoneNumber::class))]
    protected ?PhoneNumberCollection $phoneNumbers = null;

    #[OA\Property(property: 'birth_details', ref: BirthDetails::class)]
    protected BirthDetails $birthDetails;

    #[OA\Property(property: 'identification_documents', type: 'array', items: new OA\Items(ref: IdentificationDocument::class))]
    protected ?IdentificationDocumentCollection $identificationDocuments = null;

    #[OA\Property(property: 'emails', type: 'array', items: new OA\Items(ref: Email::class))]
    protected ?EmailCollection $emails = null;

    public function getId(): string
    {
        return $this->id;
    }

    public function setId(string $id): void
    {
        $this->id = $id;
    }

    public function getNames(): NameCollection
    {
        return $this->names ??= new NameCollection();
    }

    public function setNames(?NameCollection $names): void
    {
        $this->names = $names;
    }

    public function getPrimaryResidence(): Address
    {
        return $this->primaryResidence;
    }

    public function setPrimaryResidence(Address $primaryResidence): void
    {
        $this->primaryResidence = $primaryResidence;
    }

    public function getPhoneNumbers(): PhoneNumberCollection
    {
        return $this->phoneNumbers ??= new PhoneNumberCollection();
    }

    public function setPhoneNumbers(?PhoneNumberCollection $phoneNumbers): void
    {
        $this->phoneNumbers = $phoneNumbers;
    }

    public function getBirthDetails(): BirthDetails
    {
        return $this->birthDetails;
    }

    public function setBirthDetails(BirthDetails $birthDetails): void
    {
        $this->birthDetails = $birthDetails;
    }

    public function getIdentificationDocuments(): IdentificationDocumentCollection
    {
        return $this->identificationDocuments ??= new IdentificationDocumentCollection();
    }

    public function setIdentificationDocuments(?IdentificationDocumentCollection $identificationDocuments): void
    {
        $this->identificationDocuments = $identificationDocuments;
    }

    public function getEmails(): EmailCollection
    {
        return $this->emails ??= new EmailCollection();
    }

    public function setEmails(?EmailCollection $emails): void
    {
        $this->emails = $emails;
    }
}
