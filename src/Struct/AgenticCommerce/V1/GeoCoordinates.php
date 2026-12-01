<?php declare(strict_types=1);
/*
 * (c) shopware AG <info@shopware.com>
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Shopware\PayPalSDK\Struct\AgenticCommerce\V1;

use OpenApi\Attributes as OA;
use Shopware\PayPalSDK\Struct\Pattern;
use Shopware\PayPalSDK\Struct\Struct;

/**
 * @experimental
 */
#[OA\Schema(schema: 'paypal_agentic_commerce_v1_geo_coordinates')]
class GeoCoordinates extends Struct
{
    /**
     * Latitude coordinate in decimal degrees (-90 to 90). WGS84 datum.
     */
    #[OA\Property(
        property: 'latitude',
        type: 'string',
        pattern: Pattern::LATITUDE
    )]
    protected ?string $latitude = null;

    /**
     * Longitude coordinate in decimal degrees (-180 to 180). WGS84 datum.
     */
    #[OA\Property(
        property: 'longitude',
        type: 'string',
        pattern: Pattern::LONGITUDE
    )]
    protected ?string $longitude = null;

    /**
     * Administrative subdivision code (state, province, region).
     * ISO 3166-2 format without country prefix (e.g., 'CA' for California, 'ON' for Ontario).
     */
    #[OA\Property(
        property: 'subdivision',
        type: 'string',
        maxLength: 10,
        minLength: 1,
        pattern: Pattern::UPPER_ALNUM_HYPHEN
    )]
    protected ?string $subdivision = null;

    /**
     * ISO 3166-1 alpha-2 country code for the coordinate location.
     */
    #[OA\Property(
        property: 'country_code',
        type: 'string',
        maxLength: 2,
        minLength: 2,
        pattern: Pattern::ISO_COUNTRY_CODE
    )]
    protected ?string $countryCode = null;

    public function getLatitude(): ?string
    {
        return $this->latitude;
    }

    public function setLatitude(?string $latitude): void
    {
        $this->latitude = $latitude;
    }

    public function getLongitude(): ?string
    {
        return $this->longitude;
    }

    public function setLongitude(?string $longitude): void
    {
        $this->longitude = $longitude;
    }

    public function getSubdivision(): ?string
    {
        return $this->subdivision;
    }

    public function setSubdivision(?string $subdivision): void
    {
        $this->subdivision = $subdivision;
    }

    public function getCountryCode(): ?string
    {
        return $this->countryCode;
    }

    public function setCountryCode(?string $countryCode): void
    {
        $this->countryCode = $countryCode;
    }
}
