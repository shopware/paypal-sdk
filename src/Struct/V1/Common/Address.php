<?php declare(strict_types=1);
/*
 * (c) shopware AG <info@shopware.com>
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Shopware\PayPalSDK\Struct\V1\Common;

use OpenApi\Attributes as OA;
use Shopware\PayPalSDK\Struct\Pattern;
use Shopware\PayPalSDK\Struct\Struct;

#[OA\Schema(schema: 'paypal_v1_common_address', required: ['line1', 'city', 'country_code', 'postal_code'])]
class Address extends Struct
{
    #[OA\Property(property: 'line1', type: 'string')]
    protected string $line1;

    #[OA\Property(property: 'line2', type: 'string')]
    protected ?string $line2 = null;

    #[OA\Property(property: 'city', type: 'string')]
    protected string $city;

    #[OA\Property(property: 'country_code', type: 'string', minLength: 2, maxLength: 2, pattern: Pattern::COUNTRY_CODE)]
    protected string $countryCode;

    #[OA\Property(property: 'postal_code', type: 'string')]
    protected string $postalCode;

    #[OA\Property(property: 'state', type: 'string')]
    protected ?string $state = null;

    #[OA\Property(property: 'phone', type: 'string')]
    protected ?string $phone = null;

    public function getLine1(): string
    {
        return $this->line1;
    }

    public function setLine1(string $line1): void
    {
        $this->line1 = $line1;
    }

    public function getLine2(): ?string
    {
        return $this->line2;
    }

    public function setLine2(?string $line2): void
    {
        $this->line2 = $line2;
    }

    public function getCity(): string
    {
        return $this->city;
    }

    public function setCity(string $city): void
    {
        $this->city = $city;
    }

    public function getCountryCode(): string
    {
        return $this->countryCode;
    }

    public function setCountryCode(string $countryCode): void
    {
        $this->countryCode = $countryCode;
    }

    public function getPostalCode(): string
    {
        return $this->postalCode;
    }

    public function setPostalCode(string $postalCode): void
    {
        $this->postalCode = $postalCode;
    }

    public function getState(): ?string
    {
        return $this->state;
    }

    public function setState(?string $state): void
    {
        $this->state = $state;
    }

    public function getPhone(): ?string
    {
        return $this->phone;
    }

    public function setPhone(?string $phone): void
    {
        $this->phone = $phone;
    }

    public function jsonSerialize(): array
    {
        $data = parent::jsonSerialize();
        unset($data['line_1'], $data['line_2']);

        return [
            ...$data,
            ...($this->isset('line1') ? ['line1' => $this->line1] : []),
            ...($this->isset('line2') ? ['line2' => $this->line2] : []),
        ];
    }
}
