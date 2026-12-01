<?php declare(strict_types=1);
/*
 * (c) shopware AG <info@shopware.com>
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Shopware\PayPalSDK\Struct\V1\Reporting;

use OpenApi\Attributes as OA;
use Shopware\PayPalSDK\Struct\Pattern;
use Shopware\PayPalSDK\Struct\Struct;

#[OA\Schema(schema: 'paypal_v1_reporting_balances', required: ['account_id', 'as_of_time', 'last_refresh_time'])]
class Balances extends Struct
{
    #[OA\Property(property: 'balances', type: 'array', items: new OA\Items(ref: Balance::class), maxItems: 200)]
    protected ?BalanceCollection $balances = null;

    #[OA\Property(property: 'account_id', type: 'string', minLength: 13, maxLength: 13, pattern: Pattern::ACCOUNT_ID)]
    protected string $accountId;

    #[OA\Property(property: 'as_of_time', type: 'string', format: 'date-time', minLength: 20, maxLength: 64, pattern: Pattern::DATE_TIME)]
    protected string $asOfTime;

    #[OA\Property(property: 'last_refresh_time', type: 'string', format: 'date-time', minLength: 20, maxLength: 64, pattern: Pattern::DATE_TIME)]
    protected string $lastRefreshTime;

    public function getBalances(): BalanceCollection
    {
        return $this->balances ??= new BalanceCollection();
    }

    public function setBalances(?BalanceCollection $balances): void
    {
        $this->balances = $balances;
    }

    public function getAccountId(): string
    {
        return $this->accountId;
    }

    public function setAccountId(string $accountId): void
    {
        $this->accountId = $accountId;
    }

    public function getAsOfTime(): string
    {
        return $this->asOfTime;
    }

    public function setAsOfTime(string $asOfTime): void
    {
        $this->asOfTime = $asOfTime;
    }

    public function getLastRefreshTime(): string
    {
        return $this->lastRefreshTime;
    }

    public function setLastRefreshTime(string $lastRefreshTime): void
    {
        $this->lastRefreshTime = $lastRefreshTime;
    }
}
