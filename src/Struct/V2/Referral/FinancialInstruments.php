<?php declare(strict_types=1);
/*
 * (c) shopware AG <info@shopware.com>
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Shopware\PayPalSDK\Struct\V2\Referral;

use OpenApi\Attributes as OA;
use Shopware\PayPalSDK\Struct\Struct;
use Shopware\PayPalSDK\Struct\V2\Referral\FinancialInstruments\Bank;
use Shopware\PayPalSDK\Struct\V2\Referral\FinancialInstruments\BankCollection;

#[OA\Schema(schema: 'paypal_v2_referral_financial_instruments')]
class FinancialInstruments extends Struct
{
    #[OA\Property(property: 'banks', type: 'array', items: new OA\Items(ref: Bank::class), maxItems: 5)]
    protected ?BankCollection $banks = null;

    public function getBanks(): BankCollection
    {
        return $this->banks ??= new BankCollection();
    }

    public function setBanks(?BankCollection $banks): void
    {
        $this->banks = $banks;
    }
}
