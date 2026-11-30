<?php declare(strict_types=1);
/*
 * (c) shopware AG <info@shopware.com>
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Shopware\PayPalSDK\Struct\V2\Referral;

use OpenApi\Attributes as OA;
use Shopware\PayPalSDK\Struct\Struct;
use Shopware\PayPalSDK\Struct\V2\Referral\BusinessEntity\Address;
use Shopware\PayPalSDK\Struct\V2\Referral\BusinessEntity\AddressCollection;

#[OA\Schema(schema: 'paypal_v2_referral_business_entity')]
class BusinessEntity extends Struct
{
    #[OA\Property(property: 'addresses', type: 'array', items: new OA\Items(ref: Address::class), maxItems: 5)]
    protected ?AddressCollection $addresses = null;

    public function getAddresses(): AddressCollection
    {
        return $this->addresses ??= new AddressCollection();
    }

    public function setAddresses(?AddressCollection $addresses): void
    {
        $this->addresses = $addresses;
    }
}
