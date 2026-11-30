<?php declare(strict_types=1);
/*
 * (c) shopware AG <info@shopware.com>
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Shopware\PayPalSDK\Struct\V1\Reporting\Transactions;

use OpenApi\Attributes as OA;
use Shopware\PayPalSDK\Struct\Struct;

#[OA\Schema(schema: 'paypal_v1_reporting_transactions_transaction_detail')]
class TransactionDetail extends Struct
{
    #[OA\Property(property: 'transaction_info', ref: TransactionInfo::class)]
    protected ?TransactionInfo $transactionInfo = null;

    #[OA\Property(property: 'payer_info', ref: PayerInfo::class)]
    protected ?PayerInfo $payerInfo = null;

    #[OA\Property(property: 'shipping_info', ref: ShippingInfo::class)]
    protected ?ShippingInfo $shippingInfo = null;

    #[OA\Property(property: 'cart_info', ref: CartInfo::class)]
    protected ?CartInfo $cartInfo = null;

    #[OA\Property(property: 'store_info', ref: StoreInfo::class)]
    protected ?StoreInfo $storeInfo = null;

    #[OA\Property(property: 'auction_info', ref: AuctionInfo::class)]
    protected ?AuctionInfo $auctionInfo = null;

    #[OA\Property(property: 'incentive_info', ref: IncentiveInfo::class)]
    protected ?IncentiveInfo $incentiveInfo = null;

    public function getTransactionInfo(): ?TransactionInfo
    {
        return $this->transactionInfo;
    }

    public function setTransactionInfo(?TransactionInfo $transactionInfo): void
    {
        $this->transactionInfo = $transactionInfo;
    }

    public function getPayerInfo(): ?PayerInfo
    {
        return $this->payerInfo;
    }

    public function setPayerInfo(?PayerInfo $payerInfo): void
    {
        $this->payerInfo = $payerInfo;
    }

    public function getShippingInfo(): ?ShippingInfo
    {
        return $this->shippingInfo;
    }

    public function setShippingInfo(?ShippingInfo $shippingInfo): void
    {
        $this->shippingInfo = $shippingInfo;
    }

    public function getCartInfo(): ?CartInfo
    {
        return $this->cartInfo;
    }

    public function setCartInfo(?CartInfo $cartInfo): void
    {
        $this->cartInfo = $cartInfo;
    }

    public function getStoreInfo(): ?StoreInfo
    {
        return $this->storeInfo;
    }

    public function setStoreInfo(?StoreInfo $storeInfo): void
    {
        $this->storeInfo = $storeInfo;
    }

    public function getAuctionInfo(): ?AuctionInfo
    {
        return $this->auctionInfo;
    }

    public function setAuctionInfo(?AuctionInfo $auctionInfo): void
    {
        $this->auctionInfo = $auctionInfo;
    }

    public function getIncentiveInfo(): ?IncentiveInfo
    {
        return $this->incentiveInfo;
    }

    public function setIncentiveInfo(?IncentiveInfo $incentiveInfo): void
    {
        $this->incentiveInfo = $incentiveInfo;
    }
}
