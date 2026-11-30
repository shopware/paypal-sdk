<?php declare(strict_types=1);
/*
 * (c) shopware AG <info@shopware.com>
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Shopware\PayPalSDK\Struct\V1\Payment\PaymentInstruction;

use OpenApi\Attributes as OA;
use Shopware\PayPalSDK\Struct\Struct;

#[OA\Schema(
    schema: 'paypal_v1_payment_payment_instruction_recipient_banking_instruction',
    required: ['bank_name', 'account_holder_name', 'international_bank_account_number', 'bank_identifier_code']
)]
class RecipientBankingInstruction extends Struct
{
    #[OA\Property(property: 'bank_name', type: 'string')]
    protected string $bankName;

    #[OA\Property(property: 'account_holder_name', type: 'string')]
    protected string $accountHolderName;

    #[OA\Property(property: 'international_bank_account_number', type: 'string')]
    protected string $internationalBankAccountNumber;

    #[OA\Property(property: 'bank_identifier_code', type: 'string')]
    protected string $bankIdentifierCode;

    public function getBankName(): string
    {
        return $this->bankName;
    }

    public function setBankName(string $bankName): void
    {
        $this->bankName = $bankName;
    }

    public function getAccountHolderName(): string
    {
        return $this->accountHolderName;
    }

    public function setAccountHolderName(string $accountHolderName): void
    {
        $this->accountHolderName = $accountHolderName;
    }

    public function getInternationalBankAccountNumber(): string
    {
        return $this->internationalBankAccountNumber;
    }

    public function setInternationalBankAccountNumber(string $internationalBankAccountNumber): void
    {
        $this->internationalBankAccountNumber = $internationalBankAccountNumber;
    }

    public function getBankIdentifierCode(): string
    {
        return $this->bankIdentifierCode;
    }

    public function setBankIdentifierCode(string $bankIdentifierCode): void
    {
        $this->bankIdentifierCode = $bankIdentifierCode;
    }
}
