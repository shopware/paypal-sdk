<?php declare(strict_types=1);
/*
 * (c) shopware AG <info@shopware.com>
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Shopware\PayPalSDK\Struct\V2\Referral\FinancialInstruments;

use OpenApi\Attributes as OA;
use Shopware\PayPalSDK\Struct\Pattern;
use Shopware\PayPalSDK\Struct\Struct;
use Shopware\PayPalSDK\Struct\V2\Referral\FinancialInstruments\Bank\BranchLocation;
use Shopware\PayPalSDK\Struct\V2\Referral\FinancialInstruments\Bank\Mandate;

#[OA\Schema(schema: 'paypal_v2_referral_financial_instruments_bank', required: ['account_number', 'account_type'])]
class Bank extends Struct
{
    public const string ACCOUNT_TYPE_CHECKING = 'CHECKING';
    public const string ACCOUNT_TYPE_SAVINGS = 'SAVINGS';

    #[OA\Property(property: 'nick_name', type: 'string', minLength: 1, maxLength: 50, pattern: Pattern::BANK_NICK_NAME)]
    protected ?string $nickName = null;

    #[OA\Property(property: 'account_number', type: 'string', minLength: 1, maxLength: 50, pattern: Pattern::BANK_ACCOUNT_NUMBER)]
    protected string $accountNumber;

    #[OA\Property(property: 'account_type', type: 'string', enum: [self::ACCOUNT_TYPE_CHECKING, self::ACCOUNT_TYPE_SAVINGS], minLength: 1, maxLength: 50, pattern: Pattern::UPPER_ALNUM_UNDERSCORE)]
    protected string $accountType;

    #[OA\Property(property: 'currency_code', type: 'string', minLength: 3, maxLength: 3)]
    protected ?string $currencyCode = null;

    #[OA\Property(property: 'branch_location', ref: BranchLocation::class)]
    protected ?BranchLocation $branchLocation = null;

    #[OA\Property(property: 'mandate', ref: Mandate::class)]
    protected ?Mandate $mandate = null;

    public function getNickName(): ?string
    {
        return $this->nickName;
    }

    public function setNickName(?string $nickName): void
    {
        $this->nickName = $nickName;
    }

    public function getAccountNumber(): string
    {
        return $this->accountNumber;
    }

    public function setAccountNumber(string $accountNumber): void
    {
        $this->accountNumber = $accountNumber;
    }

    public function getAccountType(): string
    {
        return $this->accountType;
    }

    public function setAccountType(string $accountType): void
    {
        $this->accountType = $accountType;
    }

    public function getCurrencyCode(): ?string
    {
        return $this->currencyCode;
    }

    public function setCurrencyCode(?string $currencyCode): void
    {
        $this->currencyCode = $currencyCode;
    }

    public function getBranchLocation(): ?BranchLocation
    {
        return $this->branchLocation;
    }

    public function setBranchLocation(?BranchLocation $branchLocation): void
    {
        $this->branchLocation = $branchLocation;
    }

    public function getMandate(): ?Mandate
    {
        return $this->mandate;
    }

    public function setMandate(?Mandate $mandate): void
    {
        $this->mandate = $mandate;
    }
}
