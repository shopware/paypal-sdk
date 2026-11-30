<?php declare(strict_types=1);
/*
 * (c) shopware AG <info@shopware.com>
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Shopware\PayPalSDK\Struct\AgenticCommerce\V1\Value;

use OpenApi\Attributes as OA;
use Shopware\PayPalSDK\Contract\Struct\AgenticCommerce\V1\Value\ValueInterface;
use Shopware\PayPalSDK\Struct\Struct;

/**
 * @experimental
 */
#[OA\Schema(
    schema: 'paypal_agentic_commerce_v1_value_terms_acceptance_value',
    required: ['accepted', 'terms_versions']
)]
class TermsAcceptanceValue extends Struct implements ValueInterface
{
    /**
     * Whether terms were accepted
     */
    #[OA\Property(property: 'accepted', type: 'boolean')]
    protected bool $accepted;

    /**
     * Version of terms accepted
     */
    #[OA\Property(property: 'terms_versions', type: 'string')]
    protected string $termsVersions;

    /**
     * When terms were accepted
     */
    #[OA\Property(property: 'acceptance_date', type: 'string')]
    protected ?string $acceptanceDate = null;

    /**
     * IP address of acceptance
     */
    #[OA\Property(property: 'ip_address', type: 'string')]
    protected ?string $ipAddress = null;

    public function isAccepted(): bool
    {
        return $this->accepted;
    }

    public function setAccepted(bool $accepted): void
    {
        $this->accepted = $accepted;
    }

    public function getTermsVersions(): string
    {
        return $this->termsVersions;
    }

    public function setTermsVersions(string $termsVersions): void
    {
        $this->termsVersions = $termsVersions;
    }

    public function getAcceptanceDate(): ?string
    {
        return $this->acceptanceDate;
    }

    public function setAcceptanceDate(?string $acceptanceDate): void
    {
        $this->acceptanceDate = $acceptanceDate;
    }

    public function getIpAddress(): ?string
    {
        return $this->ipAddress;
    }

    public function setIpAddress(?string $ipAddress): void
    {
        $this->ipAddress = $ipAddress;
    }
}
