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
use Shopware\PayPalSDK\Struct\V1\Common\Link;
use Shopware\PayPalSDK\Struct\V1\Common\LinkCollection;
use Shopware\PayPalSDK\Struct\V1\Reporting\Transactions\TransactionDetail;
use Shopware\PayPalSDK\Struct\V1\Reporting\Transactions\TransactionDetailCollection;

#[OA\Schema(
    schema: 'paypal_v1_reporting_transactions',
    required: ['account_number', 'start_date', 'end_date', 'last_refreshed_datetime', 'page', 'total_items', 'total_pages']
)]
class Transactions extends Struct
{
    #[OA\Property(property: 'transaction_details', type: 'array', items: new OA\Items(ref: TransactionDetail::class), minItems: 1)]
    protected ?TransactionDetailCollection $transactionDetails = null;

    #[OA\Property(property: 'account_number', type: 'string', minLength: 1, maxLength: 255, pattern: Pattern::ALNUM_OR_EMPTY)]
    protected string $accountNumber;

    #[OA\Property(property: 'start_date', type: 'string', format: 'date-time', minLength: 20, maxLength: 64, pattern: Pattern::DATE_TIME)]
    protected string $startDate;

    #[OA\Property(property: 'end_date', type: 'string', format: 'date-time', minLength: 20, maxLength: 64, pattern: Pattern::DATE_TIME)]
    protected string $endDate;

    #[OA\Property(property: 'last_refreshed_datetime', type: 'string', format: 'date-time', minLength: 20, maxLength: 64, pattern: Pattern::DATE_TIME)]
    protected string $lastRefreshedDatetime;

    #[OA\Property(property: 'page', type: 'integer', minimum: 0, maximum: 2147483647)]
    protected int $page;

    #[OA\Property(property: 'total_items', type: 'integer', minimum: 0, maximum: 2147483647)]
    protected int $totalItems;

    #[OA\Property(property: 'total_pages', type: 'integer', minimum: 0, maximum: 2147483647)]
    protected int $totalPages;

    #[OA\Property(property: 'links', type: 'array', items: new OA\Items(ref: Link::class), minItems: 1)]
    protected ?LinkCollection $links = null;

    public function getTransactionDetails(): TransactionDetailCollection
    {
        return $this->transactionDetails ??= new TransactionDetailCollection();
    }

    public function setTransactionDetails(?TransactionDetailCollection $transactionDetails): void
    {
        $this->transactionDetails = $transactionDetails;
    }

    public function getAccountNumber(): string
    {
        return $this->accountNumber;
    }

    public function setAccountNumber(string $accountNumber): void
    {
        $this->accountNumber = $accountNumber;
    }

    public function getStartDate(): string
    {
        return $this->startDate;
    }

    public function setStartDate(string $startDate): void
    {
        $this->startDate = $startDate;
    }

    public function getEndDate(): string
    {
        return $this->endDate;
    }

    public function setEndDate(string $endDate): void
    {
        $this->endDate = $endDate;
    }

    public function getLastRefreshedDatetime(): string
    {
        return $this->lastRefreshedDatetime;
    }

    public function setLastRefreshedDatetime(string $lastRefreshedDatetime): void
    {
        $this->lastRefreshedDatetime = $lastRefreshedDatetime;
    }

    public function getPage(): int
    {
        return $this->page;
    }

    public function setPage(int $page): void
    {
        $this->page = $page;
    }

    public function getTotalItems(): int
    {
        return $this->totalItems;
    }

    public function setTotalItems(int $totalItems): void
    {
        $this->totalItems = $totalItems;
    }

    public function getTotalPages(): int
    {
        return $this->totalPages;
    }

    public function setTotalPages(int $totalPages): void
    {
        $this->totalPages = $totalPages;
    }

    public function getLinks(): LinkCollection
    {
        return $this->links ??= new LinkCollection();
    }

    public function setLinks(?LinkCollection $links): void
    {
        $this->links = $links;
    }
}
