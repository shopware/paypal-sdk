<?php declare(strict_types=1);
/*
 * (c) shopware AG <info@shopware.com>
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Shopware\PayPalSDK\Struct\V1\Disputes\Common;

use OpenApi\Attributes as OA;
use Shopware\PayPalSDK\Struct\Pattern;
use Shopware\PayPalSDK\Struct\Struct;

#[OA\Schema(
    schema: 'paypal_v1_disputes_common_return_details',
    required: ['return_time', 'mode', 'receipt', 'return_confirmation_number', 'returned']
)]
class ReturnDetails extends Struct
{
    #[OA\Property(property: 'return_time', type: 'string', format: 'date-time', minLength: 20, maxLength: 64, pattern: Pattern::DATE_TIME)]
    protected string $returnTime;

    #[OA\Property(property: 'mode', type: 'string', minLength: 1, maxLength: 255, pattern: Pattern::UPPER_UNDERSCORE)]
    protected string $mode;

    #[OA\Property(property: 'receipt', type: 'boolean')]
    protected bool $receipt;

    #[OA\Property(property: 'return_confirmation_number', type: 'string', minLength: 1, maxLength: 255, pattern: Pattern::ALNUM_COLON_HYPHEN)]
    protected string $returnConfirmationNumber;

    #[OA\Property(property: 'returned', type: 'boolean')]
    protected bool $returned;

    public function getReturnTime(): string
    {
        return $this->returnTime;
    }

    public function setReturnTime(string $returnTime): void
    {
        $this->returnTime = $returnTime;
    }

    public function getMode(): string
    {
        return $this->mode;
    }

    public function setMode(string $mode): void
    {
        $this->mode = $mode;
    }

    public function isReceipt(): bool
    {
        return $this->receipt;
    }

    public function setReceipt(bool $receipt): void
    {
        $this->receipt = $receipt;
    }

    public function getReturnConfirmationNumber(): string
    {
        return $this->returnConfirmationNumber;
    }

    public function setReturnConfirmationNumber(string $returnConfirmationNumber): void
    {
        $this->returnConfirmationNumber = $returnConfirmationNumber;
    }

    public function isReturned(): bool
    {
        return $this->returned;
    }

    public function setReturned(bool $returned): void
    {
        $this->returned = $returned;
    }
}
