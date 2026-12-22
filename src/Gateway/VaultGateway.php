<?php declare(strict_types=1);
/*
 * (c) shopware AG <info@shopware.com>
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Shopware\PayPalSDK\Gateway;

use Shopware\PayPalSDK\Contract\Context\ApiContextInterface;
use Shopware\PayPalSDK\Struct\V3\PaymentToken;

class VaultGateway extends AbstractGateway
{
    public const GATEWAY_URL = '/v3/vault';

    public function getPaymentToken(string $paymentTokenId, ApiContextInterface $context): PaymentToken
    {
        return $this->request(
            'GET',
            self::GATEWAY_URL . '/payment-tokens/' . $paymentTokenId,
            null,
            PaymentToken::class,
            $context,
        );
    }
}
