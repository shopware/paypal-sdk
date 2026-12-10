<?php declare(strict_types=1);
/*
 * (c) shopware AG <info@shopware.com>
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Shopware\PayPalSDK\Struct\V2\Referral\IndividualOwner;

use OpenApi\Attributes as OA;
use Shopware\PayPalSDK\Struct\Pattern;
use Shopware\PayPalSDK\Struct\Struct;

#[OA\Schema(schema: 'paypal_v2_referral_individual_owner_birth_details', required: ['date_of_birth'])]
class BirthDetails extends Struct
{
    #[OA\Property(property: 'date_of_birth', type: 'string', minLength: 10, maxLength: 10, pattern: Pattern::DATE, format: 'date')]
    protected string $dateOfBirth;

    public function getDateOfBirth(): string
    {
        return $this->dateOfBirth;
    }

    public function setDateOfBirth(string $dateOfBirth): void
    {
        $this->dateOfBirth = $dateOfBirth;
    }
}
